<?php
include 'auth.php';
include __DIR__ . '/../includes/db.php';

if (!isset($_GET['id'])) {
    die("Product ID missing.");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($product) {
    $filePath = __DIR__ . '/../' . $product['image'];
    if (!empty($product['image']) && file_exists($filePath)) {
        unlink($filePath);
    }

    $delete = $conn->prepare("DELETE FROM products WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
}

header("Location: view_products.php");
exit();
?>