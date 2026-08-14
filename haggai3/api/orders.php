<?php
// api/orders.php
// GET                       -> list all orders, each with its items[]
// POST action=create        -> create a new order + its items
// POST action=update_status -> change an order's status (pending/approved/rejected/dispatched)
// POST action=delete        -> delete an order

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
    $orders = $pdo->query("SELECT * FROM orders ORDER BY iso_date ASC, id ASC")->fetchAll();

    $itemsStmt = $pdo->prepare("SELECT product_id AS id, name, price, qty FROM order_items WHERE order_id = ?");

    $out = array_map(function ($o) use ($itemsStmt) {
        $itemsStmt->execute([$o['id']]);
        $items = $itemsStmt->fetchAll();
        foreach ($items as &$it) {
            $it['price'] = (float)$it['price'];
            $it['qty'] = (int)$it['qty'];
        }
        return [
            'id' => $o['id'],
            'customer' => [
                'name' => $o['customer_name'],
                'phone' => $o['customer_phone'],
                'email' => $o['customer_email'],
                'address' => $o['customer_address'],
                'note' => $o['customer_note'],
            ],
            'items' => $items,
            'total' => (float)$o['total'],
            'status' => $o['status'],
            'date' => $o['date_created'],
            'isoDate' => $o['iso_date'],
            'receiptImg' => $o['receipt_img'],
        ];
    }, $orders);

    echo json_encode($out);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? 'create';

    if ($action === 'update_status') {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$input['status'] ?? 'pending', $input['id'] ?? '']);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$input['id'] ?? '']);
        echo json_encode(['success' => true]);
        exit;
    }

    // action === 'create'
    $o = $input['order'] ?? [];
    $c = $o['customer'] ?? [];

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("
            INSERT INTO orders (id, customer_name, customer_phone, customer_email, customer_address, customer_note, total, status, receipt_img, date_created, iso_date)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?)
        ");
        $stmt->execute([
            $o['id'],
            $c['name'] ?? '',
            $c['phone'] ?? '',
            $c['email'] ?? '',
            $c['address'] ?? '',
            $c['note'] ?? '',
            $o['total'] ?? 0,
            $o['receiptImg'] ?? null,
            $o['date'] ?? date('Y-m-d H:i:s'),
            $o['isoDate'] ?? date('Y-m-d'),
        ]);

        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, name, price, qty) VALUES (?, ?, ?, ?, ?)");
        foreach (($o['items'] ?? []) as $it) {
            $itemStmt->execute([$o['id'], $it['id'] ?? null, $it['name'] ?? '', $it['price'] ?? 0, $it['qty'] ?? 1]);
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'id' => $o['id']]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
