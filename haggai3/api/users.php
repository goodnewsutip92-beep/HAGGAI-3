<?php
// api/users.php
// POST action=register     -> create a new account
// POST action=login        -> verify email/phone + password
// POST action=social_login -> find-or-create a user (Google/Facebook demo sign-in)

include '../db.php';

// This file needs to respond as JSON, unlike shop.php / admin2.php which include
// the same db.php to render as HTML -- so these headers live here, not in db.php.
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

function userToArray($u) {
    return [
        'id' => 'u' . $u['id'],
        'name' => $u['name'],
        'email' => $u['email'],
        'phone' => $u['phone'],
        'walletBalance' => (float)$u['wallet_balance'],
        'joined' => date('n/j/Y', strtotime($u['joined'])),
    ];
}

if ($action === 'register') {
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $pass = $input['password'] ?? '';

    if (!$name || !$email || !$phone || !$pass) {
        http_response_code(400);
        echo json_encode(['error' => 'All fields are required.']);
        exit;
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
    $check->execute([$email, $phone]);
    if ($check->fetch()) {
        http_response_code(409);
        echo json_encode(['error' => 'Account already exists. Please sign in.']);
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, provider) VALUES (?, ?, ?, ?, 'local')");
    $stmt->execute([$name, $email, $phone, $hash]);

    $newId = $pdo->lastInsertId();
    $u = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $u->execute([$newId]);
    echo json_encode(['success' => true, 'user' => userToArray($u->fetch())]);
    exit;
}

if ($action === 'login') {
    $id = trim($input['id'] ?? ''); // email or phone
    $pass = $input['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
    $stmt->execute([$id, $id]);
    $u = $stmt->fetch();

    if (!$u) {
        http_response_code(404);
        echo json_encode(['error' => 'Account not found. Please register first.']);
        exit;
    }
    if (!password_verify($pass, $u['password'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Incorrect password.']);
        exit;
    }

    echo json_encode(['success' => true, 'user' => userToArray($u)]);
    exit;
}

if ($action === 'social_login') {
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $phone = trim($input['phone'] ?? '08000000000');
    $provider = $input['provider'] ?? 'Google';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if (!$u) {
        $randPass = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO users (name, email, phone, password, provider) VALUES (?, ?, ?, ?, ?)");
        $ins->execute([$name, $email, $phone, $randPass, $provider]);
        $newId = $pdo->lastInsertId();
        $u = $pdo->query("SELECT * FROM users WHERE id = $newId")->fetch();
    }

    echo json_encode(['success' => true, 'user' => userToArray($u)]);
    exit;
}

if ($action === 'list') {
    $rows = $pdo->query("SELECT * FROM users ORDER BY joined DESC")->fetchAll();
    $out = array_map(function ($u) {
        return [
            'name' => $u['name'],
            'email' => $u['email'],
            'phone' => $u['phone'] ?: 'N/A',
            'registered' => date('n/j/Y', strtotime($u['joined'])),
            'walletBalance' => (float)$u['wallet_balance'],
        ];
    }, $rows);
    echo json_encode($out);
    exit;
}

if ($action === 'update_wallet') {
    $email = $input['email'] ?? '';
    $amount = $input['walletBalance'] ?? 0;
    $stmt = $pdo->prepare("UPDATE users SET wallet_balance = ? WHERE email = ?");
    $stmt->execute([$amount, $email]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Unknown action']);
