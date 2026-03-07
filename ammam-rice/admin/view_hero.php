<?php
session_start();
include '../includes/db.php';

/* OPTIONAL LOGIN CHECK
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}
*/

$message = '';
$error = '';

/* DELETE HERO */
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];

    $getImage = $conn->prepare("SELECT image FROM hero WHERE id=?");
    $getImage->bind_param("i", $id);
    $getImage->execute();
    $imgResult = $getImage->get_result();

    if($imgResult && $imgResult->num_rows > 0){
        $heroRow = $imgResult->fetch_assoc();
        $imagePath = $heroRow['image'] ?? '';

        $stmt = $conn->prepare("DELETE FROM hero WHERE id=?");
        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            if(!empty($imagePath) && file_exists("../" . $imagePath)){
                @unlink("../" . $imagePath);
            }
            $message = "Hero slide deleted successfully.";
        } else {
            $error = "Failed to delete hero slide.";
        }
    } else {
        $error = "Hero slide not found.";
    }
}

/* FETCH HERO SLIDES */
$heroes = [];
$result = $conn->query("SELECT * FROM hero ORDER BY id DESC");
if($result){
    while($row = $result->fetch_assoc()){
        $heroes[] = $row;
    }
}

$totalHeroes = count($heroes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Hero Slides | Ammam Admin</title>

<style>
:root{
  --gold:#b07a2d;
  --brown:#5a3e1b;
  --dark:#2b1c0d;
  --green:#6fbf3d;
  --light-green:#8ed957;
  --bg:#f7f4ee;
  --card:#ffffff;
  --text:#333333;
  --muted:#777;
  --border:#e9dfcf;
  --shadow:0 15px 40px rgba(0,0,0,0.10);
  --shadow-lg:0 22px 50px rgba(0,0,0,0.16);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI',sans-serif;
}

body{
  background:linear-gradient(180deg,#faf8f3,#f3eee5);
  color:var(--text);
}

.admin-wrap{
  display:grid;
  grid-template-columns:280px 1fr;
  min-height:100vh;
}

/* SIDEBAR */
.sidebar{
  background:
    linear-gradient(180deg, rgba(43,28,13,0.98), rgba(90,62,27,0.98)),
    radial-gradient(circle at top right, rgba(142,217,87,.12), transparent 25%);
  color:white;
  padding:28px 20px;
  position:sticky;
  top:0;
  height:100vh;
  overflow:auto;
}

.sidebar h2{
  font-size:24px;
  margin-bottom:8px;
}

.sidebar p{
  font-size:13px;
  color:rgba(255,255,255,0.7);
  margin-bottom:24px;
}

.sidebar a{
  display:flex;
  align-items:center;
  gap:10px;
  color:#eee;
  text-decoration:none;
  padding:13px 14px;
  border-radius:14px;
  margin-bottom:8px;
  transition:.25s ease;
}

.sidebar a:hover,
.sidebar a.active{
  background:rgba(255,255,255,0.10);
  color:#fff;
  transform:translateX(4px);
}

/* MAIN */
.main{
  padding:34px;
}

.topbar{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:20px;
  flex-wrap:wrap;
  margin-bottom:26px;
}

.topbar h1{
  font-size:32px;
  color:var(--brown);
}

.topbar p{
  color:var(--muted);
  margin-top:6px;
}

.top-actions{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
}

.btn{
  border:none;
  padding:13px 20px;
  border-radius:999px;
  font-weight:700;
  cursor:pointer;
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  transition:.25s ease;
}

.btn-primary{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:white;
  box-shadow:0 12px 26px rgba(111,191,61,.24);
}

.btn-primary:hover{
  transform:translateY(-2px);
}

.btn-secondary{
  background:#f3ebde;
  color:var(--brown);
}

.btn-secondary:hover{
  background:#ebdfcb;
}

/* ALERTS */
.message{
  padding:14px 18px;
  border-radius:14px;
  margin-bottom:18px;
  font-weight:600;
}

.message.success{
  background:#edf8e8;
  color:#2f6b1f;
  border:1px solid #d8edcc;
}

.message.error{
  background:#fff0f0;
  color:#a02929;
  border:1px solid #f1d2d2;
}

/* STATS */
.stats-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:18px;
  margin-bottom:24px;
}

.stat-card{
  background:var(--card);
  border-radius:22px;
  padding:22px;
  box-shadow:var(--shadow);
  border:1px solid var(--border);
  position:relative;
  overflow:hidden;
}

.stat-card::before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:4px;
  background:linear-gradient(90deg,var(--gold),var(--light-green));
}

.stat-card h3{
  color:var(--muted);
  font-size:14px;
  margin-bottom:10px;
}

.stat-card .number{
  font-size:32px;
  font-weight:800;
  color:var(--brown);
}

/* TABLE AREA */
.card{
  background:var(--card);
  border-radius:24px;
  box-shadow:var(--shadow);
  border:1px solid var(--border);
  overflow:hidden;
}

.card-header{
  padding:22px 24px;
  border-bottom:1px solid var(--border);
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:16px;
  flex-wrap:wrap;
}

.card-header h3{
  color:var(--brown);
  font-size:22px;
}

.table-wrap{
  overflow:auto;
}

table{
  width:100%;
  border-collapse:collapse;
  min-width:1000px;
}

th, td{
  padding:18px 16px;
  border-bottom:1px solid #f1eadf;
  text-align:left;
  vertical-align:top;
}

th{
  background:#fcfaf6;
  color:var(--brown);
  font-size:14px;
}

td{
  color:#555;
  font-size:14px;
}

.hero-thumb{
  width:120px;
  height:78px;
  border-radius:12px;
  object-fit:cover;
  display:block;
  box-shadow:0 8px 18px rgba(0,0,0,.10);
  border:1px solid #eee2d0;
}

.hero-title{
  font-weight:800;
  color:var(--brown);
  margin-bottom:6px;
  font-size:16px;
}

.hero-subtitle{
  color:#666;
  line-height:1.7;
  max-width:280px;
}

.link-chip{
  display:inline-block;
  padding:8px 10px;
  border-radius:999px;
  background:#f7f2e9;
  color:var(--brown);
  font-size:12px;
  font-weight:700;
  margin:2px 0;
}

.action-group{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
}

.btn-sm{
  padding:10px 14px;
  border-radius:999px;
  font-size:13px;
  font-weight:700;
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  transition:.25s ease;
}

.btn-edit{
  background:#f3ebde;
  color:var(--brown);
}

.btn-edit:hover{
  background:#eadfcb;
}

.btn-delete{
  background:#fff0f0;
  color:#b53333;
}

.btn-delete:hover{
  background:#ffdede;
}

.empty-box{
  padding:60px 24px;
  text-align:center;
}

.empty-box h3{
  color:var(--brown);
  margin-bottom:10px;
}

.empty-box p{
  color:#777;
  margin-bottom:18px;
}

@media (max-width:980px){
  .admin-wrap{
    grid-template-columns:1fr;
  }

  .sidebar{
    position:relative;
    height:auto;
  }

  .main{
    padding:22px;
  }
}
</style>
</head>
<body>

<div class="admin-wrap">

  <aside class="sidebar">
    <h2>Ammam Admin</h2>
    <p>Manage your website content professionally</p>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="site_settings.php">⚙️ Site Settings</a>
    <a href="contact_settings.php">📞 Contact Settings</a>
    <a href="add_hero.php">🖼️ Add Hero Slide</a>
    <a href="view_hero.php" class="active">🎞️ View Hero Slides</a>
    <a href="add_product.php">📦 Add Product</a>
    <a href="view_products.php">📋 View Products</a>
    <a href="add_gallery.php">🖼️ Add Gallery</a>
    <a href="view_gallery.php">🗂️ View Gallery</a>
    <a href="add_news.php">📰 Add News</a>
    <a href="view_news.php">📝 View News</a>
    <a href="logout.php">🚪 Logout</a>
  </aside>

  <main class="main">
    <div class="topbar">
      <div>
        <h1>Hero Slides</h1>
        <p>Manage homepage slider content, images, and action buttons.</p>
      </div>

      <div class="top-actions">
        <a href="add_hero.php" class="btn btn-primary">+ Add New Slide</a>
        <a href="../index.php" target="_blank" class="btn btn-secondary">Preview Homepage</a>
      </div>
    </div>

    <?php if($message): ?>
      <div class="message success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if($error): ?>
      <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="stats-grid">
      <div class="stat-card">
        <h3>Total Hero Slides</h3>
        <div class="number"><?php echo $totalHeroes; ?></div>
      </div>

      <div class="stat-card">
        <h3>Homepage Status</h3>
        <div class="number"><?php echo $totalHeroes > 0 ? 'Live' : 'Empty'; ?></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3>All Hero Slides</h3>
      </div>

      <?php if($totalHeroes > 0): ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Image</th>
                <th>Content</th>
                <th>Buttons</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($heroes as $hero): ?>
                <tr>
                  <td>
                    <img class="hero-thumb" src="../<?php echo htmlspecialchars($hero['image'] ?: 'images/bb.jpeg'); ?>" alt="Hero Slide">
                  </td>

                  <td>
                    <div class="hero-title"><?php echo htmlspecialchars($hero['title'] ?? 'Untitled Slide'); ?></div>
                    <div class="hero-subtitle">
                      <?php echo htmlspecialchars(mb_strimwidth($hero['subtitle'] ?? '', 0, 120, '...')); ?>
                    </div>
                  </td>

                  <td>
                    <?php if(!empty($hero['button1_text'])): ?>
                      <div class="link-chip">
                        <?php echo htmlspecialchars($hero['button1_text']); ?> → <?php echo htmlspecialchars($hero['button1_link'] ?? '#'); ?>
                      </div>
                    <?php endif; ?>

                    <?php if(!empty($hero['button2_text'])): ?>
                      <div class="link-chip">
                        <?php echo htmlspecialchars($hero['button2_text']); ?> → <?php echo htmlspecialchars($hero['button2_link'] ?? '#'); ?>
                      </div>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php echo !empty($hero['created_at']) ? htmlspecialchars(date('d M Y', strtotime($hero['created_at']))) : '—'; ?>
                  </td>

                  <td>
                    <div class="action-group">
                      <a class="btn-sm btn-edit" href="edit_hero.php?id=<?php echo (int)$hero['id']; ?>">Edit</a>
                      <a class="btn-sm btn-delete" href="view_hero.php?delete=<?php echo (int)$hero['id']; ?>" onclick="return confirm('Are you sure you want to delete this hero slide?');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-box">
          <h3>No Hero Slides Yet</h3>
          <p>Your homepage slider is empty. Add your first slide now.</p>
          <a href="add_hero.php" class="btn btn-primary">Add First Hero Slide</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

</div>

</body>
</html>