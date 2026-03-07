<?php
include 'includes/db.php';

/* SAFE QUERY HELPER */
function tableExists($conn, $tableName){
    $tableName = $conn->real_escape_string($tableName);
    $check = $conn->query("SHOW TABLES LIKE '{$tableName}'");
    return $check && $check->num_rows > 0;
}

function safeFetchOne($conn, $table, $orderBy = 'id DESC'){
    if(!tableExists($conn, $table)){
        return null;
    }
    $result = $conn->query("SELECT * FROM {$table} ORDER BY {$orderBy} LIMIT 1");
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
}

function safeFetchMany($conn, $table, $limit = 200, $orderBy = 'id DESC'){
    if(!tableExists($conn, $table)){
        return [];
    }
    $rows = [];
    $result = $conn->query("SELECT * FROM {$table} ORDER BY {$orderBy} LIMIT {$limit}");
    if($result){
        while($row = $result->fetch_assoc()){
            $rows[] = $row;
        }
    }
    return $rows;
}

/* LOAD DATA */
$site = safeFetchOne($conn, 'site_settings');
$contact = safeFetchOne($conn, 'contact_info');
$products = safeFetchMany($conn, 'products', 200);

$site_name = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';
$logo = $site['logo'] ?? '';

$address = $contact['address'] ?? 'Kano State Nigeria';
$phone = $contact['phone'] ?? '+234 903 174 0606';
$email = $contact['email'] ?? 'info@ammamrice.com';

/* CATEGORY HELPER */
function normalizeCategory($value){
    $value = strtolower(trim((string)$value));

    if($value === '') return 'premium';
    if(strpos($value, 'family') !== false) return 'family';
    if(strpos($value, 'bulk') !== false) return 'bulk';
    if(strpos($value, 'wholesale') !== false) return 'bulk';
    if(strpos($value, 'commercial') !== false) return 'bulk';
    if(strpos($value, 'distributor') !== false) return 'bulk';
    if(strpos($value, 'mini') !== false) return 'family';
    if(strpos($value, 'premium') !== false) return 'premium';

    return preg_replace('/[^a-z0-9_-]/', '', $value) ?: 'premium';
}

function categoryLabel($value){
    $norm = normalizeCategory($value);
    if($norm === 'family') return 'Family Pack';
    if($norm === 'bulk') return 'Bulk Supply';
    return 'Premium';
}

$totalProducts = count($products);
$premiumCount = 0;
$familyCount = 0;
$bulkCount = 0;

foreach($products as $p){
    $cat = normalizeCategory($p['category'] ?? '');
    if($cat === 'premium') $premiumCount++;
    if($cat === 'family') $familyCount++;
    if($cat === 'bulk') $bulkCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Products | <?php echo htmlspecialchars($site_name); ?></title>

<style>
:root{
  --gold:#b07a2d;
  --brown:#5a3e1b;
  --dark:#2f1f0d;
  --deep:#22160a;
  --green:#6fbf3d;
  --light-green:#8ed957;
  --white:#ffffff;
  --bg:#f8f6f1;
  --bg-soft:#fbf8f2;
  --text:#333333;
  --muted:#6e6a64;
  --border:#ece2d3;
  --shadow:0 15px 40px rgba(0,0,0,0.12);
  --shadow-lg:0 28px 70px rgba(0,0,0,0.18);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

html{
  scroll-behavior:smooth;
}

body{
  font-family:'Segoe UI',sans-serif;
  background:linear-gradient(180deg,#fcfaf6,#f7f2ea);
  color:var(--text);
  overflow-x:hidden;
}

.particles{
  position:fixed;
  inset:0;
  pointer-events:none;
  overflow:hidden;
  z-index:1;
}

.particle{
  position:absolute;
  width:12px;
  height:20px;
  background:linear-gradient(180deg,#f5ebc8,#e4cb7a);
  border-radius:50% 50% 45% 45%;
  opacity:.13;
  animation:floatUp linear infinite;
}

@keyframes floatUp{
  0%{transform:translateY(105vh) rotate(0deg);opacity:0;}
  20%{opacity:.13;}
  100%{transform:translateY(-120px) rotate(180deg);opacity:0;}
}

header{
  position:sticky;
  top:0;
  width:100%;
  z-index:1000;
  background:rgba(34,22,10,.90);
  backdrop-filter:blur(12px);
  box-shadow:0 10px 28px rgba(0,0,0,0.12);
  border-bottom:1px solid rgba(255,255,255,.05);
}

.header-wrap{
  width:min(1200px,92%);
  margin:auto;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:16px 0;
  gap:20px;
}

.brand{
  display:flex;
  align-items:center;
  gap:14px;
  min-width:0;
}

.logo-box{
  width:54px;
  height:54px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--brown),var(--gold));
  overflow:hidden;
  flex-shrink:0;
  display:flex;
  align-items:center;
  justify-content:center;
  box-shadow:0 10px 24px rgba(0,0,0,.18);
}

.logo-box img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.logo-fallback{
  color:white;
  font-weight:800;
  font-size:18px;
}

.logo-text{
  color:white;
  font-size:22px;
  font-weight:800;
  letter-spacing:.6px;
  line-height:1.1;
}

nav ul{
  list-style:none;
  display:flex;
  gap:6px;
  align-items:center;
  flex-wrap:wrap;
  justify-content:flex-end;
}

nav a{
  color:white;
  text-decoration:none;
  padding:12px 16px;
  border-radius:10px;
  transition:.3s ease;
  font-weight:500;
  position:relative;
}

nav a::after{
  content:"";
  position:absolute;
  left:16px;
  right:16px;
  bottom:8px;
  height:2px;
  background:linear-gradient(90deg,var(--light-green),var(--green));
  transform:scaleX(0);
  transform-origin:left;
  transition:.3s ease;
}

nav a:hover,
nav a.active{
  color:var(--light-green);
  background:rgba(255,255,255,.08);
}

nav a:hover::after,
nav a.active::after{
  transform:scaleX(1);
}

.hero{
  min-height:68vh;
  background:
    linear-gradient(rgba(0,0,0,.66),rgba(0,0,0,.46)),
    url('images/bb.jpeg') center/cover no-repeat;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
  padding:60px 20px;
  position:relative;
  overflow:hidden;
}

.hero::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at 20% 20%, rgba(255,255,255,.09), transparent 20%),
    radial-gradient(circle at 80% 35%, rgba(142,217,87,.16), transparent 18%),
    radial-gradient(circle at 50% 78%, rgba(176,122,45,.16), transparent 20%);
  animation:floatGlow 7s ease-in-out infinite alternate;
}

.hero::after{
  content:"";
  position:absolute;
  inset:auto 0 0 0;
  height:140px;
  background:linear-gradient(to top, rgba(248,246,241,1), rgba(248,246,241,0));
}

@keyframes floatGlow{
  from{transform:scale(1) translateY(0);}
  to{transform:scale(1.05) translateY(-12px);}
}

.hero-box{
  width:min(980px,92%);
  background:rgba(0,0,0,.18);
  backdrop-filter:blur(10px);
  border:1px solid rgba(255,255,255,.12);
  border-radius:34px;
  padding:46px 28px;
  position:relative;
  z-index:2;
  box-shadow:var(--shadow-lg);
  animation:heroReveal 1s ease;
}

@keyframes heroReveal{
  from{opacity:0; transform:translateY(26px) scale(.98);}
  to{opacity:1; transform:translateY(0) scale(1);}
}

.hero-badge{
  display:inline-block;
  padding:10px 20px;
  border-radius:30px;
  background:rgba(255,255,255,.12);
  border:1px solid rgba(255,255,255,.16);
  margin-bottom:18px;
  font-weight:600;
  color:white;
  animation:badgeFloat 3s ease-in-out infinite;
  box-shadow:0 12px 24px rgba(0,0,0,.10);
}

@keyframes badgeFloat{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-5px);}
}

.hero h1{
  font-size:clamp(2.5rem,5vw,4.8rem);
  margin-bottom:16px;
  color:white;
  line-height:1.03;
  text-shadow:0 10px 26px rgba(0,0,0,.28);
}

.hero p{
  line-height:1.9;
  color:#f0f0f0;
  max-width:760px;
  margin:0 auto 28px;
  font-size:1.06rem;
}

.hero-actions{
  display:flex;
  justify-content:center;
  gap:14px;
  flex-wrap:wrap;
}

.hero-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:185px;
  text-decoration:none;
  padding:14px 26px;
  border-radius:40px;
  font-weight:700;
  transition:.3s ease;
}

.hero-btn.primary{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:white;
  box-shadow:0 14px 30px rgba(111,191,61,.24);
}

.hero-btn.primary:hover{
  transform:translateY(-4px) scale(1.03);
}

.hero-btn.secondary{
  border:2px solid rgba(255,255,255,.72);
  color:white;
  background:rgba(255,255,255,.04);
}

.hero-btn.secondary:hover{
  background:white;
  color:var(--brown);
}

section{
  width:min(1200px,92%);
  margin:auto;
  position:relative;
  z-index:2;
}

.section{
  padding:100px 0;
}

.section-title{
  text-align:center;
  font-size:clamp(2rem,4vw,2.9rem);
  color:var(--brown);
  margin-bottom:14px;
}

.section-subtitle{
  text-align:center;
  max-width:760px;
  margin:0 auto 42px;
  color:var(--muted);
  line-height:1.9;
}

.reveal{
  opacity:0;
  transform:translateY(55px);
  transition:all .9s ease;
}

.reveal.active{
  opacity:1;
  transform:translateY(0);
}

.stats-strip{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:18px;
  margin-bottom:34px;
}

.stat-card{
  background:linear-gradient(135deg,#fff,#fcf8f1);
  border:1px solid var(--border);
  border-radius:24px;
  box-shadow:var(--shadow);
  padding:24px;
  text-align:center;
  transition:.3s ease;
}

.stat-card:hover{
  transform:translateY(-6px);
  box-shadow:var(--shadow-lg);
}

.stat-card h3{
  color:var(--muted);
  font-size:14px;
  margin-bottom:10px;
}

.stat-card .num{
  color:var(--brown);
  font-weight:800;
  font-size:34px;
}

.filter-bar{
  background:linear-gradient(135deg,#fff,#fcf9f3);
  border:1px solid var(--border);
  border-radius:26px;
  box-shadow:var(--shadow);
  padding:18px;
  margin-bottom:34px;
  position:relative;
  overflow:hidden;
}

.filter-bar::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at top right, rgba(176,122,45,.08), transparent 24%),
    radial-gradient(circle at bottom left, rgba(111,191,61,.08), transparent 22%);
}

.filter-inner{
  position:relative;
  z-index:2;
  display:flex;
  justify-content:center;
  gap:12px;
  flex-wrap:wrap;
}

.filter-btn{
  border:none;
  background:white;
  color:var(--brown);
  padding:13px 24px;
  border-radius:40px;
  font-weight:700;
  cursor:pointer;
  transition:.3s ease;
  box-shadow:0 8px 20px rgba(0,0,0,.06);
}

.filter-btn:hover,
.filter-btn.active{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:white;
  transform:translateY(-3px);
  box-shadow:0 12px 26px rgba(111,191,61,.22);
}

.product-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(270px,1fr));
  gap:32px;
}

.product-card{
  background:white;
  border-radius:30px;
  overflow:hidden;
  box-shadow:var(--shadow);
  transition:.4s ease;
  position:relative;
  border:1px solid #f1e8dc;
  transform-style:preserve-3d;
}

.product-card::before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:4px;
  background:linear-gradient(90deg,var(--gold),var(--light-green));
  z-index:2;
}

.product-card::after{
  content:"";
  position:absolute;
  top:-120%;
  left:-30%;
  width:160%;
  height:220%;
  background:linear-gradient(120deg,transparent,rgba(255,255,255,.36),transparent);
  transform:rotate(20deg);
  transition:.8s ease;
  pointer-events:none;
}

.product-card:hover::after{
  top:120%;
}

.product-card:hover{
  transform:translateY(-14px) rotateX(2deg) rotateY(-2deg);
  box-shadow:var(--shadow-lg);
}

.product-image{
  position:relative;
  overflow:hidden;
  background:
    radial-gradient(circle at top right, rgba(176,122,45,.10), transparent 26%),
    radial-gradient(circle at bottom left, rgba(111,191,61,.10), transparent 22%),
    linear-gradient(180deg,#fff,#f8f3ea);
  padding:20px;
}

.product-image img{
  width:100%;
  height:290px;
  object-fit:contain;
  display:block;
  transition:.5s ease;
  filter:drop-shadow(0 18px 28px rgba(0,0,0,.10));
}

.product-card:hover .product-image img{
  transform:scale(1.07) rotate(-1deg);
}

.product-badge{
  position:absolute;
  top:16px;
  left:16px;
  background:linear-gradient(45deg,var(--brown),var(--gold));
  color:white;
  padding:8px 14px;
  border-radius:24px;
  font-size:12px;
  font-weight:700;
  letter-spacing:.4px;
  box-shadow:0 10px 18px rgba(0,0,0,.12);
}

.stock-badge{
  position:absolute;
  top:16px;
  right:16px;
  padding:8px 14px;
  border-radius:24px;
  font-size:12px;
  font-weight:700;
  letter-spacing:.4px;
  box-shadow:0 10px 18px rgba(0,0,0,.10);
}

.stock-ok{
  background:#edf8e8;
  color:#2f6b1f;
}

.stock-low{
  background:#fff6e8;
  color:#9d6807;
}

.stock-out{
  background:#fff0f0;
  color:#b52f2f;
}

.product-info{
  padding:24px;
}

.product-info h3{
  color:var(--brown);
  margin-bottom:10px;
  font-size:24px;
}

.product-info p{
  color:#666;
  line-height:1.85;
  margin-bottom:20px;
  min-height:82px;
}

.product-meta-top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  margin-bottom:18px;
  flex-wrap:wrap;
}

.product-price{
  color:var(--green);
  font-weight:800;
  font-size:20px;
}

.product-size{
  color:var(--brown);
  font-weight:700;
  background:#faf4eb;
  border:1px solid var(--border);
  padding:8px 12px;
  border-radius:20px;
  font-size:13px;
}

.product-actions{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
}

.product-btn{
  display:inline-flex;
  justify-content:center;
  align-items:center;
  text-decoration:none;
  border:none;
  cursor:pointer;
  padding:12px 20px;
  border-radius:30px;
  font-weight:700;
  transition:.3s ease;
}

.product-btn.primary{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:white;
  box-shadow:0 12px 26px rgba(111,191,61,.24);
}

.product-btn.primary:hover{
  transform:translateY(-3px);
}

.product-btn.outline{
  background:white;
  color:var(--brown);
  border:2px solid #dccdb8;
}

.product-btn.outline:hover{
  background:var(--brown);
  border-color:var(--brown);
  color:white;
}

.empty-box{
  background:white;
  border-radius:28px;
  box-shadow:var(--shadow);
  border:1px solid var(--border);
  padding:50px 24px;
  text-align:center;
}

.empty-box h3{
  color:var(--brown);
  margin-bottom:10px;
  font-size:28px;
}

.empty-box p{
  color:#666;
  line-height:1.8;
  max-width:600px;
  margin:0 auto 18px;
}

.cta{
  padding:10px 0 100px;
}

.cta-box{
  background:linear-gradient(135deg,var(--brown),var(--gold));
  color:white;
  border-radius:34px;
  padding:60px 28px;
  text-align:center;
  box-shadow:0 20px 55px rgba(90,62,27,.25);
  position:relative;
  overflow:hidden;
}

.cta-box::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at top right, rgba(255,255,255,.15), transparent 30%),
    radial-gradient(circle at bottom left, rgba(142,217,87,.14), transparent 26%);
}

.cta-box h2,
.cta-box p,
.cta-box .btn-wrap{
  position:relative;
  z-index:2;
}

.cta-box h2{
  font-size:clamp(2rem,4vw,3rem);
  margin-bottom:14px;
}

.cta-box p{
  max-width:760px;
  margin:0 auto 24px;
  line-height:1.9;
  color:#f5f5f5;
}

.btn-wrap{
  display:flex;
  justify-content:center;
  gap:14px;
  flex-wrap:wrap;
}

.btn{
  display:inline-flex;
  justify-content:center;
  align-items:center;
  min-width:190px;
  padding:14px 28px;
  border-radius:40px;
  text-decoration:none;
  font-weight:700;
  transition:.3s ease;
}

.btn-primary{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:white;
  box-shadow:0 14px 30px rgba(111,191,61,.26);
}

.btn-primary:hover{
  transform:translateY(-4px) scale(1.02);
}

.btn-outline{
  border:2px solid rgba(255,255,255,.65);
  color:white;
  background:transparent;
}

.btn-outline:hover{
  background:white;
  color:var(--brown);
}

.modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.80);
  display:none;
  justify-content:center;
  align-items:center;
  padding:20px;
  z-index:99999;
  backdrop-filter:blur(5px);
}

.modal.active{
  display:flex;
}

.modal-box{
  background:white;
  border-radius:30px;
  width:min(980px,100%);
  overflow:hidden;
  box-shadow:0 25px 60px rgba(0,0,0,.28);
  position:relative;
  animation:fadeUp .35s ease;
}

.modal-close{
  position:absolute;
  top:14px;
  right:14px;
  width:46px;
  height:46px;
  border:none;
  border-radius:50%;
  background:rgba(0,0,0,.68);
  color:white;
  font-size:22px;
  cursor:pointer;
  z-index:5;
}

.modal-content{
  display:grid;
  grid-template-columns:1fr 1fr;
}

.modal-image{
  background:
    radial-gradient(circle at top right, rgba(176,122,45,.10), transparent 26%),
    radial-gradient(circle at bottom left, rgba(111,191,61,.10), transparent 22%),
    linear-gradient(180deg,#fff,#f8f3ea);
  padding:28px;
  display:flex;
  justify-content:center;
  align-items:center;
}

.modal-image img{
  width:100%;
  max-height:390px;
  object-fit:contain;
  filter:drop-shadow(0 18px 28px rgba(0,0,0,.12));
}

.modal-info{
  padding:36px 28px;
}

.modal-info small{
  display:inline-block;
  color:var(--green);
  font-weight:700;
  margin-bottom:10px;
  letter-spacing:.6px;
}

.modal-info h2{
  color:var(--brown);
  margin-bottom:14px;
  font-size:34px;
  line-height:1.1;
}

.modal-price{
  display:inline-block;
  margin-bottom:14px;
  font-size:22px;
  color:var(--green);
  font-weight:800;
}

.modal-stock{
  display:inline-block;
  margin-left:10px;
  margin-bottom:14px;
  padding:8px 12px;
  border-radius:20px;
  font-size:12px;
  font-weight:700;
}

.modal-info p{
  color:#666;
  line-height:1.95;
  margin-bottom:20px;
}

.modal-info .btn-wrap{
  justify-content:flex-start;
}

footer{
  background:#1f1a14;
  color:white;
  padding:65px 8% 30px;
}

.footer-grid{
  width:min(1200px,92%);
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:40px;
}

footer h3{
  margin-bottom:14px;
}

footer a{
  color:#bbb;
  text-decoration:none;
  display:block;
  margin:8px 0;
  transition:.3s ease;
}

footer a:hover{
  color:var(--light-green);
  transform:translateX(4px);
}

.copy{
  text-align:center;
  margin-top:30px;
  color:#aaa;
}

@keyframes fadeUp{
  from{opacity:0; transform:translateY(24px);}
  to{opacity:1; transform:translateY(0);}
}

@media (max-width:950px){
  .header-wrap{
    flex-direction:column;
    gap:14px;
  }

  nav ul{
    flex-wrap:wrap;
    justify-content:center;
  }

  .modal-content{
    grid-template-columns:1fr;
  }
}

@media (max-width:600px){
  .hero-box,
  .cta-box{
    padding:28px 20px;
    border-radius:24px;
  }

  .btn-wrap,
  .product-actions,
  .hero-actions{
    flex-direction:column;
  }

  .btn,
  .product-btn,
  .hero-btn{
    width:100%;
  }

  .product-info p{
    min-height:auto;
  }

  .logo-text{
    font-size:19px;
    text-align:center;
  }
}
</style>
</head>
<body>

<div class="particles">
  <span class="particle" style="left:5%;animation-duration:18s;animation-delay:1s;"></span>
  <span class="particle" style="left:15%;animation-duration:16s;animation-delay:5s;"></span>
  <span class="particle" style="left:28%;animation-duration:22s;animation-delay:3s;"></span>
  <span class="particle" style="left:40%;animation-duration:15s;animation-delay:7s;"></span>
  <span class="particle" style="left:55%;animation-duration:20s;animation-delay:4s;"></span>
  <span class="particle" style="left:68%;animation-duration:17s;animation-delay:2s;"></span>
  <span class="particle" style="left:78%;animation-duration:24s;animation-delay:6s;"></span>
  <span class="particle" style="left:90%;animation-duration:19s;animation-delay:8s;"></span>
</div>

<header>
  <div class="header-wrap">
    <div class="brand">
      <div class="logo-box">
        <?php if(!empty($logo)): ?>
          <img src="<?php echo htmlspecialchars($logo); ?>" alt="Logo">
        <?php else: ?>
          <span class="logo-fallback">AR</span>
        <?php endif; ?>
      </div>
      <div class="logo-text"><?php echo htmlspecialchars($site_name); ?></div>
    </div>

    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="product.php" class="active">Products</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="news.php">News</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="hero-box">
    <div class="hero-badge">Premium Range • Clean Packaging • Trusted Quality</div>
    <h1>Our Rice Products</h1>
    <p>
      Explore our premium rice range carefully prepared for homes, retailers, distributors, and bulk supply across Nigeria.
    </p>
    <div class="hero-actions">
      <a href="#products" class="hero-btn primary">Explore Products</a>
      <a href="contact.php" class="hero-btn secondary">Make Enquiry</a>
    </div>
  </div>
</section>

<section class="section reveal" id="products">
  <h2 class="section-title">Explore Our Premium Rice</h2>
  <p class="section-subtitle">
    Browse our available rice categories and choose the pack size or supply option that best fits your needs. All products below are loaded directly from the admin panel.
  </p>

  <div class="stats-strip">
    <div class="stat-card">
      <h3>Total Products</h3>
      <div class="num"><?php echo $totalProducts; ?></div>
    </div>
    <div class="stat-card">
      <h3>Premium Range</h3>
      <div class="num"><?php echo $premiumCount; ?></div>
    </div>
    <div class="stat-card">
      <h3>Family Packs</h3>
      <div class="num"><?php echo $familyCount; ?></div>
    </div>
    <div class="stat-card">
      <h3>Bulk Supply</h3>
      <div class="num"><?php echo $bulkCount; ?></div>
    </div>
  </div>

  <div class="filter-bar">
    <div class="filter-inner">
      <button class="filter-btn active" data-filter="all">All Products</button>
      <button class="filter-btn" data-filter="premium">Premium</button>
      <button class="filter-btn" data-filter="family">Family Pack</button>
      <button class="filter-btn" data-filter="bulk">Bulk Supply</button>
    </div>
  </div>

  <?php if(count($products) > 0): ?>
    <div class="product-grid">
      <?php foreach($products as $product): ?>
        <?php
          $title = $product['title'] ?? 'Untitled Product';
          $description = $product['description'] ?? 'No description available.';
          $image = !empty($product['image']) ? $product['image'] : 'images/ricebag.png';
          $categoryRaw = $product['category'] ?? 'premium';
          $category = normalizeCategory($categoryRaw);
          $categoryText = categoryLabel($categoryRaw);
          $price = trim((string)($product['price'] ?? ''));
          $stock = trim((string)($product['stock'] ?? ''));
          $stockLower = strtolower($stock);

          $stockClass = 'stock-low';
          $stockText = $stock !== '' ? $stock : 'Available';

          if($stockLower === 'out of stock' || $stockLower === '0'){
              $stockClass = 'stock-out';
          } elseif($stockLower === 'in stock' || $stockLower === 'available' || (is_numeric($stock) && (int)$stock > 0)){
              $stockClass = 'stock-ok';
          }

          $sizeText = 'Premium Pack';
          if(stripos($title, '50kg') !== false) $sizeText = '50kg Pack';
          elseif(stripos($title, '25kg') !== false) $sizeText = '25kg Pack';
          elseif(stripos($title, '10kg') !== false) $sizeText = '10kg Pack';
          elseif($category === 'bulk') $sizeText = 'Wholesale';
          elseif($category === 'family') $sizeText = 'Family Pack';

          $displayPrice = $price !== '' ? $price : 'Price on Request';
        ?>
        <div class="product-card reveal product-item <?php echo htmlspecialchars($category); ?>">
          <div class="product-image">
            <span class="product-badge"><?php echo htmlspecialchars($categoryText); ?></span>
            <span class="stock-badge <?php echo htmlspecialchars($stockClass); ?>"><?php echo htmlspecialchars($stockText); ?></span>
            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($title); ?>">
          </div>

          <div class="product-info">
            <h3><?php echo htmlspecialchars($title); ?></h3>
            <p><?php echo htmlspecialchars(mb_strimwidth($description, 0, 145, '...')); ?></p>

            <div class="product-meta-top">
              <span class="product-price"><?php echo htmlspecialchars($displayPrice); ?></span>
              <span class="product-size"><?php echo htmlspecialchars($sizeText); ?></span>
            </div>

            <div class="product-actions">
              <button
                class="product-btn primary open-modal"
                data-title="<?php echo htmlspecialchars($title); ?>"
                data-category="<?php echo htmlspecialchars($categoryText); ?>"
                data-image="<?php echo htmlspecialchars($image); ?>"
                data-description="<?php echo htmlspecialchars($description); ?>"
                data-price="<?php echo htmlspecialchars($displayPrice); ?>"
                data-stock="<?php echo htmlspecialchars($stockText); ?>"
                data-stockclass="<?php echo htmlspecialchars($stockClass); ?>"
              >
                View Details
              </button>

              <a href="contact.php" class="product-btn outline">Order / Enquire</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-box">
      <h3>No Products Yet</h3>
      <p>
        Products added from your admin panel will automatically appear here. Go to the admin dashboard and add your first product.
      </p>
      <a href="contact.php" class="btn btn-primary">Contact Us</a>
    </div>
  <?php endif; ?>
</section>

<section class="cta section reveal">
  <div class="cta-box">
    <h2>Need Bulk Orders or More Product Information?</h2>
    <p>
      Contact <?php echo htmlspecialchars($site_name); ?> for wholesale supply, retail partnership, bulk distribution inquiries, and more information about our premium rice range.
    </p>

    <div class="btn-wrap">
      <a href="contact.php" class="btn btn-primary">Contact Us</a>
      <a href="gallery.php" class="btn btn-outline">View Gallery</a>
    </div>
  </div>
</section>

<footer>
  <div class="footer-grid">
    <div>
      <h3>Ammam Rice</h3>
      <p>Delivering premium rice across Nigeria with trusted quality and modern processing standards.</p>
    </div>

    <div>
      <h3>Quick Links</h3>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="product.php">Products</a>
      <a href="gallery.php">Gallery</a>
      <a href="news.php">News</a>
      <a href="contact.php">Contact</a>
    </div>

    <div>
      <h3>Contact</h3>
      <p><?php echo nl2br(htmlspecialchars($address)); ?></p>
      <p><?php echo htmlspecialchars($phone); ?></p>
      <p><?php echo htmlspecialchars($email); ?></p>
    </div>
  </div>

  <div class="copy"><?php echo htmlspecialchars($footer_text); ?></div>
</footer>

<div class="modal" id="productModal">
  <div class="modal-box">
    <button class="modal-close" id="modalClose">&times;</button>
    <div class="modal-content">
      <div class="modal-image">
        <img id="modalImage" src="" alt="">
      </div>
      <div class="modal-info">
        <small id="modalCategory"></small>
        <h2 id="modalTitle"></h2>
        <div>
          <span class="modal-price" id="modalPrice"></span>
          <span class="modal-stock" id="modalStock"></span>
        </div>
        <p id="modalDescription"></p>
        <div class="btn-wrap">
          <a href="contact.php" class="btn btn-primary">Order / Enquire</a>
          <a href="gallery.php" class="btn btn-outline">View Gallery</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function revealOnScroll(){
  const reveals = document.querySelectorAll('.reveal');
  reveals.forEach((el, i) => {
    const windowHeight = window.innerHeight;
    const elementTop = el.getBoundingClientRect().top;
    const visible = 110;

    if(elementTop < windowHeight - visible){
      setTimeout(() => {
        el.classList.add('active');
      }, i * 70);
    }
  });
}
window.addEventListener('scroll', revealOnScroll);
revealOnScroll();

const filterButtons = document.querySelectorAll('.filter-btn');
const productItems = document.querySelectorAll('.product-item');

filterButtons.forEach(button => {
  button.addEventListener('click', function(){
    filterButtons.forEach(btn => btn.classList.remove('active'));
    this.classList.add('active');

    const filter = this.getAttribute('data-filter');

    productItems.forEach((item) => {
      if(filter === 'all' || item.classList.contains(filter)){
        item.style.display = 'block';
      } else {
        item.style.display = 'none';
      }
    });
  });
});

const modal = document.getElementById('productModal');
const modalClose = document.getElementById('modalClose');
const modalImage = document.getElementById('modalImage');
const modalCategory = document.getElementById('modalCategory');
const modalTitle = document.getElementById('modalTitle');
const modalDescription = document.getElementById('modalDescription');
const modalPrice = document.getElementById('modalPrice');
const modalStock = document.getElementById('modalStock');
const openButtons = document.querySelectorAll('.open-modal');

openButtons.forEach(button => {
  button.addEventListener('click', function(){
    modalImage.src = this.dataset.image;
    modalImage.alt = this.dataset.title;
    modalCategory.textContent = this.dataset.category;
    modalTitle.textContent = this.dataset.title;
    modalDescription.textContent = this.dataset.description;
    modalPrice.textContent = this.dataset.price;
    modalStock.textContent = this.dataset.stock;
    modalStock.className = 'modal-stock ' + this.dataset.stockclass;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });
});

modalClose.addEventListener('click', function(){
  modal.classList.remove('active');
  document.body.style.overflow = '';
});

modal.addEventListener('click', function(e){
  if(e.target === modal){
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }
});

document.addEventListener('keydown', function(e){
  if(e.key === 'Escape'){
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }
});

const cards = document.querySelectorAll('.product-card');
cards.forEach(card => {
  card.addEventListener('mousemove', (e) => {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    const rotateY = ((x / rect.width) - 0.5) * 6;
    const rotateX = ((y / rect.height) - 0.5) * -6;

    card.style.transform = `translateY(-14px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
  });

  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});
</script>

</body>
</html> check my code if everytin is okay 