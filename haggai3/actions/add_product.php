<?php
// This file connects to the database and saves the new product
include '../db.php'; // We use '../' because we are inside the 'actions' folder

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = uniqid(); // Creates a unique ID
    $name = $_POST['name'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];

    // Save to the database
    $stmt = $pdo->prepare("INSERT INTO products (id, name, price, unit) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id, $name, $price, $unit]);

    // Send the admin back to the admin page after saving
    header("Location: ../admin2.php");
    exit;
}
?>