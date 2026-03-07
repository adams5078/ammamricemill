<?php
include '../includes/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $imagePath = '';

    if ($title === '') {
        $error = "News title is required.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = '../uploads/news/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/news/' . $fileName;
            }
        }

        $stmt = $conn->prepare("INSERT INTO news (title, content, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $imagePath);

        if ($stmt->execute()) {
            $message = "News added successfully.";
        } else {
            $error = "Failed to add news.";
        }
    }
}

$page_title = "Add News";
include 'sidebar.php';
include 'admin_header.php';
?>

<div class="admin-main-content">
  <?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

  <div class="admin-card">
    <form method="POST" enctype="multipart/form-data" class="admin-form-grid">
      <div class="admin-form-group full">
        <label>News Title</label>
        <input type="text" name="title" required>
      </div>

      <div class="admin-form-group full">
        <label>News Content</label>
        <textarea name="content"></textarea>
      </div>

      <div class="admin-form-group full">
        <label>News Image</label>
        <input type="file" name="image" accept="image/*">
      </div>

      <div class="admin-form-group full">
        <button class="admin-btn admin-btn-primary" type="submit">Save News</button>
      </div>
    </form>
  </div>
</div>