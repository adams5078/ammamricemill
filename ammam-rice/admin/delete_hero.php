<?php
include 'auth.php';
include __DIR__ . '/../includes/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT image FROM hero_slides WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {
    $filePath = __DIR__ . '/../' . $row['image'];

    if (!empty($row['image']) && file_exists($filePath)) {
        unlink($filePath);
    }

    $delete = $conn->prepare("DELETE FROM hero_slides WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
}

header("Location: view_hero.php");
exit();
?>