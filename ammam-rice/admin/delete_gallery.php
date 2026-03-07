<?php
include 'auth.php';
include __DIR__ . '/../includes/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT image FROM gallery WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {
    if (!empty($row['image'])) {
        $filePath = __DIR__ . '/../' . $row['image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $delete = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
}

header("Location: view_gallery.php");
exit();
?>