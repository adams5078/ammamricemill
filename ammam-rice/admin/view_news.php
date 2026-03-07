<?php
include '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM news WHERE id = $id");
    header("Location: view_news.php");
    exit;
}

$result = $conn->query("SELECT * FROM news ORDER BY id DESC");

$page_title = "View News";
include 'sidebar.php';
include 'admin_header.php';
?>

<div class="admin-main-content">
  <div class="page-actions">
    <a href="add_news.php" class="admin-btn admin-btn-primary">Add News</a>
  </div>

  <div class="admin-card admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Content</th>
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
          <td><?php echo htmlspecialchars(substr($row['content'], 0, 120)); ?>...</td>
          <td>
            <a class="admin-btn admin-btn-danger" href="view_news.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this news?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>