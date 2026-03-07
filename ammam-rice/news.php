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

function safeFetchMany($conn, $table, $limit = 500, $orderBy = 'id DESC'){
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

/* DATA */
$site = safeFetchOne($conn, 'site_settings');
$contact = safeFetchOne($conn, 'contact_info');
$newsItems = safeFetchMany($conn, 'news', 500);

$site_name   = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';
$logo        = $site['logo'] ?? '';

$address = $contact['address'] ?? 'Kano State, Nigeria';
$phone   = $contact['phone'] ?? '+234 903 174 0606';
$email   = $contact['email'] ?? 'info@ammamrice.com';

/* HELPERS */
function normalizeNewsCategory($value){
    $value = strtolower(trim((string)$value));

    if($value === '') return 'general';
    if(strpos($value, 'company') !== false) return 'company';
    if(strpos($value, 'update') !== false) return 'update';
    if(strpos($value, 'product') !== false) return 'product';
    if(strpos($value, 'distribution') !== false) return 'distribution';
    if(strpos($value, 'event') !== false) return 'event';
    if(strpos($value, 'award') !== false) return 'award';
    if(strpos($value, 'media') !== false) return 'media';

    return preg_replace('/[^a-z0-9_-]/', '', $value) ?: 'general';
}

function newsCategoryLabel($value){
    $norm = normalizeNewsCategory($value);
    if($norm === 'company') return 'Company';
    if($norm === 'update') return 'Update';
    if($norm === 'product') return 'Product News';
    if($norm === 'distribution') return 'Distribution';
    if($norm === 'event') return 'Event';
    if($norm === 'award') return 'Award';
    if($norm === 'media') return 'Media';
    return 'General';
}

function formatNewsDate($value){
    if(empty($value)) return 'Recent Update';
    $time = strtotime($value);
    if(!$time) return 'Recent Update';
    return date('F j, Y', $time);
}

$totalNews = count($newsItems);
$companyCount = 0;
$productCount = 0;
$distributionCount = 0;
$eventCount = 0;

foreach($newsItems as $item){
    $cat = normalizeNewsCategory($item['category'] ?? '');
    if($cat === 'company' || $cat === 'update') $companyCount++;
    if($cat === 'product') $productCount++;
    if($cat === 'distribution') $distributionCount++;
    if($cat === 'event') $eventCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>News | <?php echo htmlspecialchars($site_name); ?></title>

<style>
:root{
  --gold:#b07a2d;
  --brown:#5a3e1b;
  --deep:#2b1c0d;
  --green:#6fbf3d;
  --light-green:#8ed957;
  --white:#ffffff;
  --muted:#6f6a62;
  --border:#eadfcd;
  --shadow:0 15px 35px rgba(0,0,0,0.14);
  --shadow-lg:0 24px 55px rgba(0,0,0,0.18);
  --shadow-xl:0 35px 90px rgba(0,0,0,0.22);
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
  background:linear-gradient(180deg,#fcfaf6,#f6f1e8);
  color:#333;
  overflow-x:hidden;
  position:relative;
}

body::before,
body::after{
  content:"";
  position:fixed;
  border-radius:50%;
  filter:blur(70px);
  z-index:-2;
  opacity:.25;
  pointer-events:none;
}

body::before{
  width:320px;
  height:320px;
  top:80px;
  left:-80px;
  background:rgba(176,122,45,.25);
  animation:blobMoveOne 16s ease-in-out infinite alternate;
}

body::after{
  width:360px;
  height:360px;
  right:-100px;
  bottom:40px;
  background:rgba(142,217,87,.22);
  animation:blobMoveTwo 20s ease-in-out infinite alternate;
}

@keyframes blobMoveOne{
  0%{transform:translate(0,0) scale(1);}
  100%{transform:translate(80px,120px) scale(1.2);}
}

@keyframes blobMoveTwo{
  0%{transform:translate(0,0) scale(1);}
  100%{transform:translate(-90px,-100px) scale(1.15);}
}

/* LOADER */
#loader{
  position:fixed;
  inset:0;
  background:linear-gradient(180deg,#fffdf8,#f8f3ea);
  display:flex;
  justify-content:center;
  align-items:center;
  flex-direction:column;
  z-index:99999;
}

.loader-pulse{
  width:88px;
  height:88px;
  border-radius:50%;
  background:radial-gradient(circle, rgba(176,122,45,.20), rgba(111,191,61,.12), transparent 70%);
  position:relative;
  animation:pulseGlow 1.8s ease-in-out infinite;
}

.loader-pulse::before,
.loader-pulse::after{
  content:"";
  position:absolute;
  inset:18px;
  border-radius:50%;
  border:3px solid rgba(176,122,45,.25);
}

.loader-pulse::after{
  inset:4px;
  border-color:rgba(111,191,61,.28);
  animation:spinLoader 3s linear infinite;
}

.loader-text{
  margin-top:18px;
  color:var(--brown);
  font-size:16px;
  font-weight:700;
  letter-spacing:1px;
}

.loader-subtext{
  margin-top:8px;
  color:#8a7f73;
  font-size:13px;
}

@keyframes pulseGlow{
  0%,100%{transform:scale(1); opacity:.9;}
  50%{transform:scale(1.08); opacity:1;}
}

@keyframes spinLoader{
  from{transform:rotate(0deg);}
  to{transform:rotate(360deg);}
}

/* PARTICLES */
.particles{
  position:fixed;
  inset:0;
  pointer-events:none;
  overflow:hidden;
  z-index:0;
}

.particle{
  position:absolute;
  width:12px;
  height:20px;
  background:linear-gradient(180deg,#f5e8b8,#e7cf75);
  border-radius:50% 50% 45% 45%;
  opacity:0.16;
  animation:rise linear infinite;
}

@keyframes rise{
  0%{
    transform:translateY(100vh) rotate(0deg);
    opacity:0;
  }
  12%{
    opacity:0.16;
  }
  100%{
    transform:translateY(-120px) rotate(180deg);
    opacity:0;
  }
}

/* HEADER */
header{
  position:sticky;
  top:0;
  z-index:1000;
  background:rgba(43,28,13,0.92);
  backdrop-filter:blur(12px);
  box-shadow:0 8px 20px rgba(0,0,0,0.12);
  transition:.35s ease;
}

header.scrolled{
  background:rgba(31,20,9,0.96);
  box-shadow:0 12px 28px rgba(0,0,0,0.16);
}

.nav-wrap{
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
  width:56px;
  height:56px;
  border-radius:50%;
  overflow:hidden;
  background:linear-gradient(135deg,var(--brown),var(--gold));
  display:flex;
  align-items:center;
  justify-content:center;
  box-shadow:0 10px 24px rgba(0,0,0,.18);
  flex-shrink:0;
}

.logo-box img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.logo-fallback{
  color:#fff;
  font-weight:800;
  font-size:18px;
}

.logo-text{
  color:#fff;
  font-size:24px;
  font-weight:800;
  letter-spacing:.7px;
  line-height:1.1;
}

nav ul{
  list-style:none;
  display:flex;
  gap:8px;
  align-items:center;
  flex-wrap:wrap;
}

nav ul li a{
  color:#fff;
  text-decoration:none;
  padding:12px 16px;
  display:block;
  font-weight:500;
  transition:.3s ease;
  border-radius:10px;
  position:relative;
}

nav ul li a::after{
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

nav ul li a:hover,
nav ul li a.active{
  color:var(--light-green);
  background:rgba(255,255,255,0.06);
}

nav ul li a:hover::after,
nav ul li a.active::after{
  transform:scaleX(1);
}

/* HERO */
.hero{
  position:relative;
  min-height:76vh;
  background:
    linear-gradient(rgba(0,0,0,0.58),rgba(0,0,0,0.42)),
    url('images/bb.jpeg') center/cover no-repeat;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  overflow:hidden;
  padding:50px 20px;
}

.hero::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at 20% 20%, rgba(255,255,255,0.10), transparent 20%),
    radial-gradient(circle at 80% 30%, rgba(142,217,87,0.18), transparent 18%),
    radial-gradient(circle at 50% 80%, rgba(255,255,255,0.08), transparent 20%);
  animation:heroMove 8s ease-in-out infinite alternate;
}

.hero::after{
  content:"";
  position:absolute;
  inset:auto 0 0 0;
  height:160px;
  background:linear-gradient(to top,#f6f1e8,transparent);
}

@keyframes heroMove{
  from{ transform:scale(1) translateY(0); }
  to{ transform:scale(1.05) translateY(-10px); }
}

.hero-content{
  position:relative;
  z-index:2;
  width:min(920px,92%);
  color:#fff;
  animation:fadeUp 1.1s ease;
  background:rgba(0,0,0,.16);
  backdrop-filter:blur(10px);
  border:1px solid rgba(255,255,255,.12);
  border-radius:34px;
  padding:46px 30px;
  box-shadow:var(--shadow-xl);
}

.hero-badge{
  display:inline-block;
  background:rgba(255,255,255,0.12);
  border:1px solid rgba(255,255,255,0.18);
  padding:10px 18px;
  border-radius:30px;
  font-size:14px;
  margin-bottom:18px;
  backdrop-filter:blur(8px);
  animation:badgeFloat 3s ease-in-out infinite;
}

@keyframes badgeFloat{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-5px);}
}

.hero-content h1{
  font-size:clamp(2.4rem,5vw,5rem);
  line-height:1.06;
  margin-bottom:18px;
  text-shadow:0 6px 20px rgba(0,0,0,0.25);
}

.hero-content p{
  font-size:clamp(1rem,2vw,1.2rem);
  max-width:760px;
  margin:0 auto 28px;
  color:#f3f3f3;
  line-height:1.9;
}

.hero-buttons{
  display:flex;
  justify-content:center;
  gap:16px;
  flex-wrap:wrap;
}

.btn{
  text-decoration:none;
  padding:14px 28px;
  border-radius:40px;
  font-weight:700;
  transition:.35s ease;
  display:inline-flex;
  align-items:center;
  justify-content:center;
}

.btn-primary{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:#fff;
  box-shadow:0 12px 24px rgba(111,191,61,0.28);
}

.btn-primary:hover{
  transform:translateY(-4px) scale(1.03);
}

.btn-secondary{
  border:2px solid rgba(255,255,255,0.6);
  color:#fff;
  background:rgba(255,255,255,0.05);
}

.btn-secondary:hover{
  background:#fff;
  color:var(--brown);
  transform:translateY(-4px);
}

/* SECTION */
.news-section{
  position:relative;
  z-index:2;
  width:min(1200px,92%);
  margin:90px auto;
}

.section-head{
  text-align:center;
  margin-bottom:34px;
}

.section-head h2{
  font-size:clamp(2rem,4vw,3rem);
  color:var(--brown);
  margin-bottom:10px;
}

.section-head p{
  max-width:720px;
  margin:auto;
  color:#666;
  font-size:17px;
  line-height:1.8;
}

/* STATS */
.stats-strip{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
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
  position:relative;
  overflow:hidden;
}

.stat-card::before{
  content:"";
  position:absolute;
  inset:0;
  background:radial-gradient(circle at top right, rgba(176,122,45,.10), transparent 30%);
}

.stat-card:hover{
  transform:translateY(-8px);
  box-shadow:var(--shadow-lg);
}

.stat-card h3{
  color:#777;
  font-size:14px;
  margin-bottom:10px;
  position:relative;
  z-index:2;
}

.stat-card .num{
  color:var(--brown);
  font-weight:800;
  font-size:34px;
  position:relative;
  z-index:2;
}

/* FILTER */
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

/* NEWS GRID */
.news-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:28px;
}

.news-card{
  position:relative;
  background:#fff;
  border-radius:24px;
  overflow:hidden;
  box-shadow:var(--shadow);
  border:1px solid #efe4d4;
  opacity:0;
  transform:translateY(50px);
  transition:opacity .7s ease, transform .7s ease, box-shadow .35s ease;
}

.news-card.show{
  opacity:1;
  transform:translateY(0);
}

.news-card:hover{
  box-shadow:var(--shadow-xl);
  transform:translateY(-10px);
}

.news-image-wrap{
  position:relative;
  overflow:hidden;
}

.news-image-wrap::after{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(to top, rgba(0,0,0,0.15), transparent);
}

.news-card img{
  width:100%;
  height:240px;
  object-fit:cover;
  display:block;
  transition:transform .7s ease;
}

.news-card:hover img{
  transform:scale(1.08);
}

.news-badge{
  position:absolute;
  top:16px;
  left:16px;
  z-index:4;
  background:linear-gradient(45deg,var(--brown),var(--gold));
  color:white;
  padding:8px 14px;
  border-radius:24px;
  font-size:12px;
  font-weight:700;
  letter-spacing:.4px;
  box-shadow:0 10px 18px rgba(0,0,0,.12);
}

.news-body{
  padding:24px;
}

.news-date{
  display:inline-block;
  margin-bottom:12px;
  color:var(--green);
  font-size:13px;
  font-weight:700;
  letter-spacing:.3px;
}

.news-body h3{
  font-size:24px;
  color:var(--brown);
  margin-bottom:12px;
  line-height:1.25;
}

.news-body p{
  color:#666;
  line-height:1.8;
  margin-bottom:18px;
}

.news-actions{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
}

.read-btn{
  border:none;
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:#fff;
  padding:12px 18px;
  border-radius:30px;
  cursor:pointer;
  font-weight:700;
  transition:.3s ease;
  box-shadow:0 10px 20px rgba(111,191,61,.22);
}

.read-btn:hover{
  transform:scale(1.05);
}

.outline-btn{
  text-decoration:none;
  border:2px solid #dccdb8;
  color:var(--brown);
  padding:10px 16px;
  border-radius:30px;
  font-weight:700;
  transition:.3s ease;
}

.outline-btn:hover{
  background:var(--brown);
  color:#fff;
  border-color:var(--brown);
}

/* EMPTY */
.empty-box{
  background:white;
  border-radius:28px;
  box-shadow:var(--shadow);
  border:1px solid var(--border);
  padding:54px 24px;
  text-align:center;
}

.empty-box h3{
  color:var(--brown);
  margin-bottom:12px;
  font-size:30px;
}

.empty-box p{
  color:#666;
  line-height:1.8;
  max-width:650px;
  margin:0 auto 20px;
}

/* MODAL */
.modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.88);
  display:none;
  justify-content:center;
  align-items:center;
  z-index:9999;
  padding:20px;
  backdrop-filter:blur(4px);
}

.modal.active{
  display:flex;
  animation:fadeIn .3s ease;
}

.modal-content{
  position:relative;
  max-width:980px;
  width:100%;
  background:#fff;
  border-radius:24px;
  overflow:hidden;
  box-shadow:0 20px 50px rgba(0,0,0,0.35);
  animation:modalRise .35s ease;
}

@keyframes modalRise{
  from{opacity:0; transform:translateY(20px) scale(.98);}
  to{opacity:1; transform:translateY(0) scale(1);}
}

.modal-content img{
  width:100%;
  max-height:420px;
  object-fit:cover;
  display:block;
  background:#eee;
}

.modal-text{
  padding:28px;
}

.modal-text .modal-badge{
  display:inline-block;
  margin-bottom:12px;
  background:linear-gradient(45deg,var(--brown),var(--gold));
  color:#fff;
  padding:8px 14px;
  border-radius:24px;
  font-size:12px;
  font-weight:700;
}

.modal-text .modal-date{
  display:block;
  color:var(--green);
  font-size:14px;
  font-weight:700;
  margin-bottom:10px;
}

.modal-text h3{
  color:var(--brown);
  margin-bottom:12px;
  font-size:32px;
  line-height:1.2;
}

.modal-text p{
  color:#555;
  line-height:1.9;
}

.close-modal{
  position:absolute;
  top:14px;
  right:16px;
  width:44px;
  height:44px;
  border:none;
  border-radius:50%;
  background:rgba(0,0,0,0.65);
  color:#fff;
  font-size:24px;
  cursor:pointer;
  z-index:2;
  transition:.25s ease;
}

.close-modal:hover{
  transform:rotate(90deg);
  background:rgba(0,0,0,0.82);
}

/* CTA */
.cta{
  width:min(1200px,92%);
  margin:0 auto 90px;
  background:linear-gradient(135deg,var(--deep),var(--gold));
  border-radius:30px;
  padding:58px 30px;
  text-align:center;
  color:#fff;
  box-shadow:var(--shadow);
  position:relative;
  z-index:2;
  overflow:hidden;
}

.cta::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at top right, rgba(255,255,255,0.15), transparent 25%),
    radial-gradient(circle at bottom left, rgba(142,217,87,0.12), transparent 20%);
  animation:ctaGlow 8s ease-in-out infinite alternate;
}

@keyframes ctaGlow{
  from{transform:scale(1);}
  to{transform:scale(1.08);}
}

.cta h2,
.cta p,
.cta .btn{
  position:relative;
  z-index:2;
}

.cta h2{
  font-size:clamp(2rem,4vw,3rem);
  margin-bottom:10px;
}

.cta p{
  max-width:700px;
  margin:0 auto 24px;
  color:#f4f4f4;
  line-height:1.85;
}

/* FOOTER */
footer{
  background:#1f1a14;
  color:#ddd;
  padding:60px 4% 25px;
  position:relative;
  z-index:2;
}

.footer-grid{
  width:min(1200px,92%);
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
  gap:30px;
}

footer h3{
  color:#fff;
  margin-bottom:14px;
}

footer a{
  color:#ccc;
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
  color:#aaa;
  margin-top:30px;
  font-size:14px;
}

@keyframes fadeUp{
  from{
    opacity:0;
    transform:translateY(35px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

@keyframes fadeIn{
  from{ opacity:0; }
  to{ opacity:1; }
}

@media (max-width:900px){
  .nav-wrap{
    flex-direction:column;
    gap:14px;
  }

  nav ul{
    flex-wrap:wrap;
    justify-content:center;
  }

  .hero{
    min-height:78vh;
  }
}

@media (max-width:600px){
  .hero-buttons{
    flex-direction:column;
    align-items:center;
  }

  .btn{
    width:90%;
    max-width:320px;
  }

  .logo-text{
    font-size:20px;
    text-align:center;
  }

  .hero-content{
    padding:32px 20px;
    border-radius:24px;
  }

  .news-card img{
    height:220px;
  }
}
</style>
</head>
<body>

<div id="loader">
  <div class="loader-pulse"></div>
  <div class="loader-text">Loading Ammam News...</div>
  <div class="loader-subtext">Company updates • product stories • announcements</div>
</div>

<div class="particles">
  <?php for($i = 0; $i < 18; $i++): ?>
    <span
      class="particle"
      style="
        left: <?php echo rand(0, 100); ?>%;
        animation-duration: <?php echo rand(12, 24); ?>s;
        animation-delay: <?php echo rand(0, 10); ?>s;
      ">
    </span>
  <?php endfor; ?>
</div>

<header id="mainHeader">
  <div class="nav-wrap">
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
        <li><a href="product.php">Products</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="news.php" class="active">News</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">Corporate Updates • Product News • Business Growth</div>
    <h1>Latest News & Announcements</h1>
    <p>
      Stay informed with the latest company developments, product updates, distribution milestones, and major announcements from <?php echo htmlspecialchars($site_name); ?>.
    </p>
    <div class="hero-buttons">
      <a href="#news" class="btn btn-primary">Read News</a>
      <a href="contact.php" class="btn btn-secondary">Contact Us</a>
    </div>
  </div>
</section>

<section class="news-section" id="news">
  <div class="section-head">
    <h2>Company News</h2>
    <p>
      Every post shown here can be managed directly from your admin panel, making this page fully dynamic and easy to update.
    </p>
  </div>

  <div class="stats-strip">
    <div class="stat-card">
      <h3>Total Posts</h3>
      <div class="num" data-target="<?php echo $totalNews; ?>">0</div>
    </div>
    <div class="stat-card">
      <h3>Company Updates</h3>
      <div class="num" data-target="<?php echo $companyCount; ?>">0</div>
    </div>
    <div class="stat-card">
      <h3>Product News</h3>
      <div class="num" data-target="<?php echo $productCount; ?>">0</div>
    </div>
    <div class="stat-card">
      <h3>Distribution</h3>
      <div class="num" data-target="<?php echo $distributionCount; ?>">0</div>
    </div>
  </div>

  <div class="filter-bar">
    <div class="filter-inner">
      <button class="filter-btn active" data-filter="all">All News</button>
      <button class="filter-btn" data-filter="company">Company</button>
      <button class="filter-btn" data-filter="update">Updates</button>
      <button class="filter-btn" data-filter="product">Products</button>
      <button class="filter-btn" data-filter="distribution">Distribution</button>
      <button class="filter-btn" data-filter="event">Events</button>
      <button class="filter-btn" data-filter="award">Awards</button>
    </div>
  </div>

  <?php if(count($newsItems) > 0): ?>
    <div class="news-grid" id="newsGrid">
      <?php foreach($newsItems as $index => $item): ?>
        <?php
          $image = !empty($item['image']) ? $item['image'] : 'images/bb.jpeg';
          $title = $item['title'] ?? 'News Update';
          $content = $item['content'] ?? ($item['description'] ?? 'No details available for this post.');
          $categoryRaw = $item['category'] ?? 'general';
          $category = normalizeNewsCategory($categoryRaw);
          $categoryLabel = newsCategoryLabel($categoryRaw);

          $newsDateRaw = $item['created_at'] ?? ($item['date'] ?? '');
          $newsDate = formatNewsDate($newsDateRaw);
        ?>
        <div class="news-card news-item <?php echo htmlspecialchars($category); ?>" data-index="<?php echo $index; ?>">
          <div class="news-image-wrap">
            <span class="news-badge"><?php echo htmlspecialchars($categoryLabel); ?></span>
            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($title); ?>">
          </div>

          <div class="news-body">
            <span class="news-date"><?php echo htmlspecialchars($newsDate); ?></span>
            <h3><?php echo htmlspecialchars($title); ?></h3>
            <p><?php echo htmlspecialchars(mb_strimwidth(strip_tags($content), 0, 145, '...')); ?></p>

            <div class="news-actions">
              <button
                class="read-btn open-modal"
                data-image="<?php echo htmlspecialchars($image); ?>"
                data-title="<?php echo htmlspecialchars($title); ?>"
                data-content="<?php echo htmlspecialchars($content); ?>"
                data-category="<?php echo htmlspecialchars($categoryLabel); ?>"
                data-date="<?php echo htmlspecialchars($newsDate); ?>"
              >
                Read More
              </button>
              <a href="contact.php" class="outline-btn">Contact Us</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-box">
      <h3>No News Posts Yet</h3>
      <p>
        News posts added from your admin panel will automatically appear here. Add your first news item to make this page active and engaging.
      </p>
      <a href="contact.php" class="btn btn-primary">Contact Us</a>
    </div>
  <?php endif; ?>
</section>

<section class="cta">
  <h2>Keep Your Audience Updated</h2>
  <p>
    Publish company developments, product announcements, milestones, and important updates directly from your admin dashboard, and they will appear here automatically.
  </p>
  <a href="contact.php" class="btn btn-primary">Contact Ammam Rice</a>
</section>

<footer>
  <div class="footer-grid">
    <div>
      <h3>Ammam Rice</h3>
      <p>Premium parboiled rice with modern processing and trusted quality across Nigeria.</p>
    </div>

    <div>
      <h3>Quick Links</h3>
      <a href="index.php">Home</a>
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

<div class="modal" id="newsModal">
  <div class="modal-content">
    <button class="close-modal" id="closeModal">&times;</button>
    <img id="modalImage" src="" alt="">
    <div class="modal-text">
      <span class="modal-badge" id="modalCategory"></span>
      <span class="modal-date" id="modalDate"></span>
      <h3 id="modalTitle"></h3>
      <p id="modalContent"></p>
    </div>
  </div>
</div>

<script>
window.addEventListener("load", function(){
  const loader = document.getElementById("loader");
  setTimeout(() => {
    loader.style.opacity = "0";
    loader.style.transition = "0.5s ease";
    setTimeout(() => {
      loader.style.display = "none";
    }, 500);
  }, 900);
});

/* sticky header */
const mainHeader = document.getElementById("mainHeader");
window.addEventListener("scroll", function(){
  if(window.scrollY > 40){
    mainHeader.classList.add("scrolled");
  }else{
    mainHeader.classList.remove("scrolled");
  }
});

/* modal */
const newsModal = document.getElementById("newsModal");
const modalImage = document.getElementById("modalImage");
const modalCategory = document.getElementById("modalCategory");
const modalDate = document.getElementById("modalDate");
const modalTitle = document.getElementById("modalTitle");
const modalContent = document.getElementById("modalContent");
const closeModal = document.getElementById("closeModal");

document.querySelectorAll(".open-modal").forEach(button => {
  button.addEventListener("click", function(){
    modalImage.src = this.dataset.image;
    modalCategory.textContent = this.dataset.category;
    modalDate.textContent = this.dataset.date;
    modalTitle.textContent = this.dataset.title;
    modalContent.textContent = this.dataset.content;
    newsModal.classList.add("active");
    document.body.style.overflow = "hidden";
  });
});

closeModal.addEventListener("click", function(){
  newsModal.classList.remove("active");
  document.body.style.overflow = "";
});

newsModal.addEventListener("click", function(e){
  if(e.target === newsModal){
    newsModal.classList.remove("active");
    document.body.style.overflow = "";
  }
});

document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    newsModal.classList.remove("active");
    document.body.style.overflow = "";
  }
});

/* filters */
const filterButtons = document.querySelectorAll('.filter-btn');
const newsCards = document.querySelectorAll('.news-item');

filterButtons.forEach(button => {
  button.addEventListener('click', function(){
    filterButtons.forEach(btn => btn.classList.remove('active'));
    this.classList.add('active');

    const filter = this.getAttribute('data-filter');

    newsCards.forEach((item, index) => {
      item.style.transition = 'opacity .35s ease, transform .35s ease';

      if(filter === 'all' || item.classList.contains(filter)){
        item.style.display = 'block';
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px) scale(.98)';
        setTimeout(() => {
          item.style.opacity = '1';
          item.style.transform = 'translateY(0) scale(1)';
        }, index * 60);
      } else {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px) scale(.98)';
        setTimeout(() => {
          item.style.display = 'none';
        }, 250);
      }
    });
  });
});

/* reveal cards */
const revealObserver = new IntersectionObserver((entries)=>{
  entries.forEach((entry)=>{
    if(entry.isIntersecting){
      entry.target.classList.add('show');
    }
  });
},{ threshold:0.15 });

newsCards.forEach((card, index)=>{
  card.style.transitionDelay = `${index * 0.05}s`;
  revealObserver.observe(card);
});

/* counters */
const counters = document.querySelectorAll('.num');
const counterObserver = new IntersectionObserver((entries)=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting && !entry.target.classList.contains('counted')){
      entry.target.classList.add('counted');
      animateCounter(entry.target);
    }
  });
}, { threshold:0.6 });

counters.forEach(counter => counterObserver.observe(counter));

function animateCounter(el){
  const target = parseInt(el.getAttribute('data-target')) || 0;
  let count = 0;
  const step = Math.max(1, Math.ceil(target / 60));

  function update(){
    count += step;
    if(count < target){
      el.textContent = count;
      requestAnimationFrame(update);
    }else{
      el.textContent = target;
    }
  }
  update();
}
</script>

</body>
</html>