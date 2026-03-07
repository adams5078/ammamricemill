<?php
include '../includes/db.php';

/* SAFE COUNT */
function tableCount($conn,$table){
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if($result && $result->num_rows > 0){
        $count = $conn->query("SELECT COUNT(*) as total FROM $table");
        if($count){
            return $count->fetch_assoc()['total'];
        }
    }
    return 0;
}

$total_products = tableCount($conn,'products');
$total_news = tableCount($conn,'news');
$total_gallery = tableCount($conn,'gallery');
$total_visitors = tableCount($conn,'visitors');
?>

<?php include 'sidebar.php'; ?>
<?php include 'admin_header.php'; ?>

<style>

.dashboard-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:24px;
margin-bottom:35px;
}

.dashboard-card{
background:white;
border-radius:18px;
padding:24px;
box-shadow:0 14px 30px rgba(0,0,0,.07);
position:relative;
overflow:hidden;
transition:.3s;
}

.dashboard-card:hover{
transform:translateY(-6px);
box-shadow:0 20px 40px rgba(0,0,0,.12);
}

.dashboard-card::before{
content:"";
position:absolute;
top:-80px;
right:-80px;
width:200px;
height:200px;
border-radius:50%;
background:radial-gradient(circle,rgba(176,122,45,.25),transparent 70%);
}

.dashboard-card h4{
font-size:14px;
color:#888;
margin-bottom:8px;
}

.dashboard-number{
font-size:36px;
font-weight:800;
color:#5a3e1b;
}

.dashboard-icon{
position:absolute;
right:20px;
bottom:20px;
font-size:38px;
opacity:.15;
}

.quick-actions{
background:white;
border-radius:18px;
padding:25px;
box-shadow:0 14px 30px rgba(0,0,0,.06);
}

.quick-actions h3{
margin-bottom:18px;
color:#5a3e1b;
}

.action-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
gap:18px;
}

.action-btn{
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
text-align:center;
padding:20px;
border-radius:14px;
background:#faf7f1;
border:1px solid #eee1cc;
text-decoration:none;
color:#5a3e1b;
font-weight:600;
transition:.25s;
}

.action-btn:hover{
background:linear-gradient(135deg,#8ed957,#6fbf3d);
color:white;
transform:translateY(-4px);
box-shadow:0 12px 25px rgba(0,0,0,.12);
}

.action-icon{
font-size:28px;
margin-bottom:8px;
}

</style>

<div class="admin-main-content">

<div class="dashboard-grid">

<div class="dashboard-card">
<h4>Total Products</h4>
<div class="dashboard-number"><?php echo $total_products; ?></div>
<div class="dashboard-icon">📦</div>
</div>

<div class="dashboard-card">
<h4>Total News</h4>
<div class="dashboard-number"><?php echo $total_news; ?></div>
<div class="dashboard-icon">📰</div>
</div>

<div class="dashboard-card">
<h4>Total Gallery Images</h4>
<div class="dashboard-number"><?php echo $total_gallery; ?></div>
<div class="dashboard-icon">🖼️</div>
</div>

<div class="dashboard-card">
<h4>Site Visitors</h4>
<div class="dashboard-number"><?php echo $total_visitors; ?></div>
<div class="dashboard-icon">👥</div>
</div>

</div>


<div class="quick-actions">

<h3>Quick Admin Actions</h3>

<div class="action-grid">

<a href="edit_product.php" class="action-btn">
<div class="action-icon">➕</div>
Add Product
</a>

<a href="view_products.php" class="action-btn">
<div class="action-icon">📦</div>
Manage Products
</a>

<a href="view_gallery.php" class="action-btn">
<div class="action-icon">🖼️</div>
Manage Gallery
</a>

<a href="view_news.php" class="action-btn">
<div class="action-icon">📰</div>
Manage News
</a>

<a href="view_hero.php" class="action-btn">
<div class="action-icon">🎞️</div>
Homepage Slides
</a>

<a href="site_settings.php" class="action-btn">
<div class="action-icon">⚙️</div>
Site Settings
</a>

</div>

</div>

</div>