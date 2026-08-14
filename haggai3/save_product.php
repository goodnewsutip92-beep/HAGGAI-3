<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO products (name, price, unit, category) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'], 
        $_POST['price'], 
        $_POST['unit'], 
        $_POST['category']
    ]);
    
    // Send the admin back to the dashboard
    header("Location: ../admin2.php?success=1");
}
?>