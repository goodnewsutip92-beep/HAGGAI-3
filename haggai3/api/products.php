<?php
// api/products.php
// GET                -> list all products
// POST action=save   -> create or update a product (upsert by id)
// POST action=delete  -> delete a product by id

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
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at ASC");
    $rows = $stmt->fetchAll();

    $out = array_map(function ($r) {
        return [
            'id' => $r['id'],
            'name' => $r['name'],
            'desc' => $r['description'],
            'price' => (float)$r['price'],
            'unit' => $r['unit'],
            'category' => $r['category'],
            'emoji' => $r['emoji'],
            'image' => $r['image'],
            'inStock' => (bool)$r['in_stock'],
        ];
    }, $rows);

    echo json_encode($out);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? 'save';

    if ($action === 'delete') {
        $id = $input['id'] ?? '';
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        exit;
    }

    // action === 'save' (create or update)
    $p = $input['product'] ?? [];
    $id = $p['id'] ?? ('p' . time() . rand(100, 999));

    $stmt = $pdo->prepare("
        INSERT INTO products (id, name, description, price, unit, category, emoji, image, in_stock)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            description = VALUES(description),
            price = VALUES(price),
            unit = VALUES(unit),
            category = VALUES(category),
            emoji = VALUES(emoji),
            image = VALUES(image),
            in_stock = VALUES(in_stock)
    ");
    $stmt->execute([
        $id,
        $p['name'] ?? '',
        $p['desc'] ?? '',
        $p['price'] ?? 0,
        $p['unit'] ?? 'unit',
        $p['category'] ?? '',
        $p['emoji'] ?? '📦',
        $p['image'] ?? null,
        !empty($p['inStock']) ? 1 : 0,
    ]);

    echo json_encode(['success' => true, 'id' => $id]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
