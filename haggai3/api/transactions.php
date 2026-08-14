<?php
// api/transactions.php
// GET                          -> list all transactions
// POST action=create           -> add a transaction (Sale or Expense)
// POST action=update           -> edit an existing transaction by id
// POST action=delete           -> delete a transaction by id
// POST action=delete_by_order  -> remove the transaction tied to an order (used when un-approving/deleting an order)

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

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM transactions ORDER BY id ASC")->fetchAll();
    $out = array_map(function ($t) {
        return [
            'id' => (int)$t['id'],
            'name' => $t['name'],
            'qty' => (float)$t['qty'],
            'measure' => $t['measure'],
            'unitPrice' => (float)$t['unit_price'],
            'type' => $t['type'],
            'orderRef' => $t['order_ref'],
            'time' => $t['tx_time'],
            'date' => $t['tx_date'],
            'isoDate' => $t['iso_date'],
        ];
    }, $rows);
    echo json_encode($out);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? 'create';

    if ($action === 'delete_by_order') {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE order_ref = ?");
        $stmt->execute([$input['orderRef'] ?? '']);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
        $stmt->execute([$input['id'] ?? 0]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'update') {
        $t = $input['tx'] ?? [];
        $stmt = $pdo->prepare("
            UPDATE transactions SET name=?, qty=?, measure=?, unit_price=?, type=? WHERE id=?
        ");
        $stmt->execute([
            $t['name'] ?? '',
            $t['qty'] ?? 1,
            $t['measure'] ?? '',
            $t['unitPrice'] ?? 0,
            $t['type'] ?? 'Sale',
            $t['id'] ?? 0,
        ]);
        echo json_encode(['success' => true]);
        exit;
    }

    // action === 'create'
    $t = $input['tx'] ?? [];

    // Prevent duplicate posting for the same order
    if (!empty($t['orderRef'])) {
        $check = $pdo->prepare("SELECT id FROM transactions WHERE order_ref = ?");
        $check->execute([$t['orderRef']]);
        if ($check->fetch()) {
            echo json_encode(['success' => true, 'skipped' => 'already posted']);
            exit;
        }
    }

    $stmt = $pdo->prepare("
        INSERT INTO transactions (name, qty, measure, unit_price, type, order_ref, tx_time, tx_date, iso_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $now = new DateTime();
    $stmt->execute([
        $t['name'] ?? '',
        $t['qty'] ?? 1,
        $t['measure'] ?? '',
        $t['unitPrice'] ?? 0,
        $t['type'] ?? 'Sale',
        $t['orderRef'] ?? null,
        $t['time'] ?? $now->format('h:i A'),
        $t['date'] ?? $now->format('n/j/Y'),
        $t['isoDate'] ?? $now->format('Y-m-d'),
    ]);

    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
