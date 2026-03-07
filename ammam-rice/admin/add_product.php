<?php
include '../includes/db.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $imagePath = '';

    if ($title === '') {
        $error = "Product title is required.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = '../uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/products/' . $fileName;
            }
        }

        $stmt = $conn->prepare("INSERT INTO products (title, description, category, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $description, $category, $price, $stock, $imagePath);

        if ($stmt->execute()) {
            $message = "Product added successfully.";
        } else {
            $error = "Failed to add product.";
        }
    }
}

$page_title = "Add Product";
include 'sidebar.php';
include 'admin_header.php';
?>

<div class="admin-main-content">
  <?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
  <?php if($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

  <div class="admin-card">
    <form method="POST" enctype="multipart/form-data" class="admin-form-grid">
      <div class="admin-form-group">
        <label>Product Title</label>
        <input type="text" name="title" required>
      </div>

      <div class="admin-form-group">
        <label>Category</label>
        <select name="category">
          <option value="Premium">Premium</option>
          <option value="Family Pack">Family Pack</option>
          <option value="Bulk Supply">Bulk Supply</option>
        </select>
      </div>

      <div class="admin-form-group">
        <label>Price</label>
        <input type="text" name="price" placeholder="₦25,000">
      </div>

      <div class="admin-form-group">
        <label>Stock</label>
        <input type="text" name="stock" placeholder="In Stock">
      </div>

      <div class="admin-form-group full">
        <label>Description</label>
        <textarea name="description"></textarea>
      </div>

      <div class="admin-form-group full">
        <label>Product Image</label>
        <input type="file" name="image" accept="image/*">
      </div>

      <div class="admin-form-group full">
        <button class="admin-btn admin-btn-primary" type="submit">Save Product</button>
      </div>
    </form>
  </div>
</div>