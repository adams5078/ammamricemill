<?php
include '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM gallery WHERE id = $id");
    header("Location: view_gallery.php");
    exit;
}

$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");

$page_title = "View Gallery";
include 'sidebar.php';
include 'admin_header.php';
?>

<div class="admin-main-content">
  <div class="page-actions">
    <a href="add_gallery.php" class="admin-btn admin-btn-primary">Add New Gallery Image</a>
  </div>

  <div class="admin-card admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Category</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td>
            <?php if(!empty($row['image'])): ?>
              <img src="../<?php echo htmlspecialchars($row['image']); ?>" class="thumb" alt="">
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo htmlspecialchars($row['category']); ?></td>
          <td><?php echo htmlspecialchars($row['description']); ?></td>
          <td>
            <a class="admin-btn admin-btn-danger" href="view_gallery.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this gallery item?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>