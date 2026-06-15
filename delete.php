<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);

// Handle the actual delete (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->query("DELETE FROM products WHERE id = $id");
    header('Location: index.php');
    exit;
}

$result = $conn->query("SELECT products_name, products_Description, product_Price, product_Stock FROM products WHERE products_ID = $id");
$product = $result->fetch_assoc();

if (!$product) {
    die("Student not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Student</title>
    <link rel="stylesheet" href="delete.css">
</head>
<body>
    <div class="container">
        <h1>Delete Student</h1>
        
        <p>Are you sure you want to delete:</p>
        <p class="name"><?= htmlspecialchars($product['products_name']) ?></p>
        <p class="details"><?= $product['products_Description'] ?> — Price <?= $product['product_Price'] ?>  — Stocks <?= $product['product_Stock'] ?></p>
        <p class="warning">This action cannot be undone.</p>
        
        <form method="POST" style="display: inline;">
            <button type="submit" class="btn-delete">Yes, Delete</button>
        </form>
        <a href="index.php" class="btn-cancel">Cancel</a>
    </div>
</body>
</html>