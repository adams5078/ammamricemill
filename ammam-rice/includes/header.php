<?php
if (!isset($site_name)) {
    $site_name = "AMMAM RICE MILL LIMITED";
}
?>

<header class="main-header" id="mainHeader">
<div class="header-wrap">

<div class="logo">
<a href="index.php"><?php echo htmlspecialchars($site_name); ?></a>
</div>

<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="about.php">About</a></li>
<li><a href="product.php">Products</a></li>
<li><a href="gallery.php">Gallery</a></li>
<li><a href="news.php">News</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>
</nav>

<div class="header-contact">
<a class="whatsapp-btn" href="https://wa.me/2349031740606" target="_blank">
Chat on WhatsApp
</a>
</div>

</div>
</header>

<style>
.main-header{
position:fixed;
top:0;
left:0;
width:100%;
z-index:1000;
background:rgba(47,31,13,0.9);
backdrop-filter:blur(10px);
}

.header-wrap{
width:min(1200px,92%);
margin:auto;
display:flex;
justify-content:space-between;
align-items:center;
padding:16px 0;
}

.logo a{
color:white;
font-weight:800;
font-size:22px;
text-decoration:none;
}

nav ul{
display:flex;
list-style:none;
gap:8px;
}

nav a{
color:white;
text-decoration:none;
padding:10px 14px;
border-radius:8px;
transition:.3s;
}

nav a:hover{
background:rgba(255,255,255,0.1);
color:#8ed957;
}

.whatsapp-btn{
background:#25D366;
padding:10px 16px;
border-radius:30px;
color:white;
text-decoration:none;
font-weight:600;
}
</style>