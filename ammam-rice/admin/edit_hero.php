<?php
include '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
$result = $conn->query("SELECT * FROM hero WHERE id = $id");
$hero = $result ? $result->fetch_assoc() : null;

if (!$hero) {
    die("Hero slide not found.");
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $button1_text = trim($_POST['button1_text'] ?? '');
    $button1_link = trim($_POST['button1_link'] ?? '');
    $button2_text = trim($_POST['button2_text'] ?? '');
    $button2_link = trim($_POST['button2_link'] ?? '');
    $imagePath = $hero['image'];

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/hero/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/hero/' . $fileName;
        }
    }

    $stmt = $conn->prepare("UPDATE hero SET title=?, subtitle=?, button1_text=?, button1_link=?, button2_text=?, button2_link=?, image=? WHERE id=?");
    $stmt->bind_param("sssssssi", $title, $subtitle, $button1_text, $button1_link, $button2_text, $button2_link, $imagePath, $id);

    if ($stmt->execute()) {
        $message = "Hero slide updated successfully.";
        $hero = $conn->query("SELECT * FROM hero WHERE id = $id")->fetch_assoc();
    } else {
        $error = "Failed to update hero slide.";
    }
}

$page_title = "Edit Hero Slide";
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
        <input type="text" name="title" value="<?php echo htmlspecialchars($hero['title']); ?>">
      </div>
      <div class="admin-form-group">
        <label>Subtitle</label>
        <input type="text" name="subtitle" value="<?php echo htmlspecialchars($hero['subtitle']); ?>">
      </div>
      <div class="admin-form-group">
        <label>Button 1 Text</label>
        <input type="text" name="button1_text" value="<?php echo htmlspecialchars($hero['button1_text']); ?>">
      </div>
      <div class="admin-form-group">
        <label>Button 1 Link</label>
        <input type="text" name="button1_link" value="<?php echo htmlspecialchars($hero['button1_link']); ?>">
      </div>
      <div class="admin-form-group">
        <label>Button 2 Text</label>
        <input type="text" name="button2_text" value="<?php echo htmlspecialchars($hero['button2_text']); ?>">
      </div>
      <div class="admin-form-group">
        <label>Button 2 Link</label>
        <input type="text" name="button2_link" value="<?php echo htmlspecialchars($hero['button2_link']); ?>">
      </div>
      <div class="admin-form-group full">
        <label>Current Image</label>
        <?php if(!empty($hero['image'])): ?>
          <img src="../<?php echo htmlspecialchars($hero['image']); ?>" class="thumb" alt="">
        <?php endif; ?>
      </div>
      <div class="admin-form-group full">
        <label>Change Image</label>
        <input type="file" name="image" accept="image/*">
      </div>
      <div class="admin-form-group full">
        <button class="admin-btn admin-btn-primary" type="submit">Update Hero Slide</button>
      </div>
    </form>
  </div>
</div>