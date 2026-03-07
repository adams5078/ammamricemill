<?php
include '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result ? $result->fetch_assoc() : null;

if (!$product) {
    die("Product not found.");
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $imagePath = $product['image'];

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/products/' . $fileName;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET title=?, description=?, category=?, price=?, stock=?, image=? WHERE id=?");
    $stmt->bind_param("ssssssi", $title, $description, $category, $price, $stock, $imagePath, $id);

    if ($stmt->execute()) {
        $message = "Product updated successfully.";
        $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
    } else {
        $error = "Failed to update product.";
    }
}

$page_title = "Edit Product";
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
        <input type="text" name="title" value="<?php echo htmlspecialchars($product['title']); ?>" required>
      </div>

      <div class="admin-form-group">
        <label>Category</label>
        <input type="text" name="category" value="<?php echo htmlspecialchars($product['category']); ?>">
      </div>

      <div class="admin-form-group">
        <label>Price</label>
        <input type="text" name="price" value="<?php echo htmlspecialchars($product['price']); ?>">
      </div>

      <div class="admin-form-group">
        <label>Stock</label>
        <input type="text" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>">
      </div>

      <div class="admin-form-group full">
        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
      </div>

      <div class="admin-form-group full">
        <label>Current Image</label>
        <?php if(!empty($product['image'])): ?>
          <img src="../<?php echo htmlspecialchars($product['image']); ?>" class="thumb" alt="">
        <?php endif; ?>
      </div>

      <div class="admin-form-group full">
        <label>Change Image</label>
        <input type="file" name="image" accept="image/*">
      </div>

      <div class="admin-form-group full">
        <button class="admin-btn admin-btn-primary" type="submit">Update Product</button>
      </div>
    </form>
  </div>
</div>