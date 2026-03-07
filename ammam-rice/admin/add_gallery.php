<?php
include '../includes/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $imagePath = '';

    if ($title === '') {
        $error = "Gallery title is required.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = '../uploads/gallery/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/gallery/' . $fileName;
            }
        }

        $stmt = $conn->prepare("INSERT INTO gallery (title, description, category, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $description, $category, $imagePath);

        if ($stmt->execute()) {
            $message = "Gallery image added successfully.";
        } else {
            $error = "Failed to add gallery image.";
        }
    }
}

$page_title = "Add Gallery";
include 'sidebar.php';
include 'admin_header.php';
?>

<div class="admin-main-content">
  <?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

  <div class="admin-card">
    <form method="POST" enctype="multipart/form-data" class="admin-form-grid">
      <div class="admin-form-group">
        <label>Title</label>
        <input type="text" name="title" required>
      </div>

      <div class="admin-form-group">
        <label>Category</label>
        <input type="text" name="category" placeholder="Facility / Processing / Packaging">
      </div>

      <div class="admin-form-group full">
        <label>Description</label>
        <textarea name="description"></textarea>
      </div>

      <div class="admin-form-group full">
        <label>Image</label>
        <input type="file" name="image" accept="image/*">
      </div>

      <div class="admin-form-group full">
        <button class="admin-btn admin-btn-primary" type="submit">Save Gallery Image</button>
      </div>
    </form>
  </div>
</div>