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
$galleryItems = safeFetchMany($conn, 'gallery', 500);

$site_name   = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';
$logo        = $site['logo'] ?? '';

$address = $contact['address'] ?? 'Kano State, Nigeria';
$phone   = $contact['phone'] ?? '+234 903 174 0606';
$email   = $contact['email'] ?? 'info@ammamrice.com';

/* CATEGORY HELPERS */
function normalizeGalleryCategory($value){
    $value = strtolower(trim((string)$value));

    if($value === '') return 'general';
    if(strpos($value, 'facility') !== false) return 'facility';
    if(strpos($value, 'factory') !== false) return 'facility';
    if(strpos($value, 'processing') !== false) return 'processing';
    if(strpos($value, 'production') !== false) return 'processing';
    if(strpos($value, 'packaging') !== false) return 'packaging';
    if(strpos($value, 'product') !== false) return 'product';
    if(strpos($value, 'warehouse') !== false) return 'warehouse';
    if(strpos($value, 'storage') !== false) return 'warehouse';

    return preg_replace('/[^a-z0-9_-]/', '', $value) ?: 'general';
}

function galleryCategoryLabel($value){
    $norm = normalizeGalleryCategory($value);
    if($norm === 'facility') return 'Facility';
    if($norm === 'processing') return 'Processing';
    if($norm === 'packaging') return 'Packaging';
    if($norm === 'product') return 'Products';
    if($norm === 'warehouse') return 'Warehouse';
    return 'General';
}

$totalGallery = count($galleryItems);
$facilityCount = 0;
$processingCount = 0;
$productCount = 0;
$packagingCount = 0;
$warehouseCount = 0;

foreach($galleryItems as $item){
    $cat = normalizeGalleryCategory($item['category'] ?? '');
    if($cat === 'facility') $facilityCount++;
    if($cat === 'processing') $processingCount++;
    if($cat === 'product') $productCount++;
    if($cat === 'packaging') $packagingCount++;
    if($cat === 'warehouse') $warehouseCount++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gallery | <?php echo htmlspecialchars($site_name); ?></title>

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
  --glass:rgba(255,255,255,0.10);
  --glass-border:rgba(255,255,255,0.16);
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

.grain-loader{
  position:relative;
  width:100px;
  height:100px;
}

.grain{
  position:absolute;
  width:18px;
  height:30px;
  background:linear-gradient(180deg,#f9f1cf,#e4d18b);
  border-radius:50% 50% 45% 45%;
  animation:grainFloat 1.5s infinite ease-in-out;
  box-shadow:0 0 14px rgba(176,122,45,0.18);
}

.grain:nth-child(1){ left:41px; top:0; animation-delay:0s; }
.grain:nth-child(2){ left:12px; top:28px; animation-delay:0.2s; transform:rotate(-25deg); }
.grain:nth-child(3){ right:12px; top:28px; animation-delay:0.4s; transform:rotate(25deg); }
.grain:nth-child(4){ left:41px; bottom:0; animation-delay:0.6s; }

.loader-ring{
  position:absolute;
  inset:8px;
  border:2px dashed rgba(176,122,45,.22);
  border-radius:50%;
  animation:spinLoader 5s linear infinite;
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

@keyframes grainFloat{
  0%,100%{ transform:translateY(0) scale(1); opacity:0.85; }
  50%{ transform:translateY(-10px) scale(1.08); opacity:1; }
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
  min-height:78vh;
  background:
    linear-gradient(rgba(0,0,0,0.58),rgba(0,0,0,0.42)),
    url('images/ammam-bag.jpg') center/contain no-repeat,
    linear-gradient(120deg,var(--gold),var(--brown));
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
.gallery-section{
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

/* GRID */
.gallery-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(270px,1fr));
  gap:28px;
}

.gallery-card{
  position:relative;
  border-radius:24px;
  overflow:hidden;
  background:#fff;
  box-shadow:var(--shadow);
  border:1px solid #efe4d4;
  opacity:0;
  transform:translateY(50px);
  transition:opacity .7s ease, transform .7s ease, box-shadow .35s ease;
  transform-style:preserve-3d;
}

.gallery-card.show{
  opacity:1;
  transform:translateY(0);
}

.gallery-card:hover{
  box-shadow:var(--shadow-xl);
}

.gallery-card::before{
  content:"";
  position:absolute;
  top:-120%;
  left:-30%;
  width:160%;
  height:220%;
  background:linear-gradient(120deg,transparent,rgba(255,255,255,.28),transparent);
  transform:rotate(18deg);
  transition:.85s ease;
  z-index:3;
  pointer-events:none;
}

.gallery-card:hover::before{
  top:120%;
}

.gallery-card img{
  width:100%;
  height:320px;
  object-fit:cover;
  display:block;
  transition:transform .7s ease, filter .7s ease;
}

.gallery-card:hover img{
  transform:scale(1.12);
  filter:saturate(1.1);
}

.gallery-card::after{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(to top, rgba(0,0,0,0.78), rgba(0,0,0,0.04));
  pointer-events:none;
}

.gallery-badge{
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

.gallery-info{
  position:absolute;
  left:0;
  right:0;
  bottom:0;
  z-index:4;
  color:#fff;
  padding:22px;
}

.gallery-info h3{
  font-size:22px;
  margin-bottom:8px;
  transform:translateY(12px);
  opacity:0;
  transition:.4s ease;
}

.gallery-info p{
  font-size:14px;
  color:#eee;
  margin-bottom:12px;
  line-height:1.7;
  transform:translateY(12px);
  opacity:0;
  transition:.5s ease;
}

.gallery-card.show .gallery-info h3,
.gallery-card.show .gallery-info p{
  transform:translateY(0);
  opacity:1;
}

.view-btn{
  border:none;
  background:linear-gradient(45deg,var(--light-green),var(--green));
  color:#fff;
  padding:10px 16px;
  border-radius:30px;
  cursor:pointer;
  font-weight:700;
  transition:.3s ease;
  box-shadow:0 10px 20px rgba(111,191,61,.22);
}

.view-btn:hover{
  transform:scale(1.06);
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

/* LIGHTBOX */
.lightbox{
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

.lightbox.active{
  display:flex;
  animation:fadeIn .3s ease;
}

.lightbox-content{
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

.lightbox-content img{
  width:100%;
  max-height:72vh;
  object-fit:cover;
  display:block;
  background:#eee;
}

.lightbox-text{
  padding:26px;
}

.lightbox-text h3{
  color:var(--brown);
  margin-bottom:8px;
  font-size:30px;
}

.lightbox-text p{
  color:#555;
  line-height:1.8;
}

.close-lightbox{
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

.close-lightbox:hover{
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
    background:
      linear-gradient(rgba(0,0,0,0.48),rgba(0,0,0,0.38)),
      url('images/ammam-bag.jpg') center/70% no-repeat,
      linear-gradient(120deg,var(--gold),var(--brown));
  }
}

@media (max-width:600px){
  .gallery-card img{
    height:240px;
  }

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
}
</style>
</head>
<body>

<div id="loader">
  <div class="grain-loader">
    <div class="loader-ring"></div>
    <div class="grain"></div>
    <div class="grain"></div>
    <div class="grain"></div>
    <div class="grain"></div>
  </div>
  <div class="loader-text">Loading Ammam Gallery...</div>
  <div class="loader-subtext">Premium visuals • modern presentation</div>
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
        <li><a href="gallery.php" class="active">Gallery</a></li>
        <li><a href="news.php">News</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">Premium Nigerian Rice • Modern Processing • Trusted Quality</div>
    <h1>Experience the World of Ammam Rice</h1>
    <p>
      Explore our facility, production process, packaging standards, and premium rice presentation through a lively visual gallery controlled directly from your admin panel.
    </p>
    <div class="hero-buttons">
      <a href="#gallery" class="btn btn-primary">View Gallery</a>
      <a href="contact.php" class="btn btn-secondary">Work With Us</a>
    </div>
  </div>
</section>

<section class="gallery-section" id="gallery">
  <div class="section-head">
    <h2>Our Visual Gallery</h2>
    <p>
      Browse images uploaded from the admin panel. Your gallery is now dynamic and ready for full backend control.
    </p>
  </div>

  <div class="stats-strip">
    <div class="stat-card">
      <h3>Total Images</h3>
      <div class="num" data-target="<?php echo $totalGallery; ?>">0</div>
    </div>
    <div class="stat-card">
      <h3>Facility</h3>
      <div class="num" data-target="<?php echo $facilityCount; ?>">0</div>
    </div>
    <div class="stat-card">
      <h3>Processing</h3>
      <div class="num" data-target="<?php echo $processingCount; ?>">0</div>
    </div>
    <div class="stat-card">
      <h3>Products</h3>
      <div class="num" data-target="<?php echo $productCount; ?>">0</div>
    </div>
  </div>

  <div class="filter-bar">
    <div class="filter-inner">
      <button class="filter-btn active" data-filter="all">All Images</button>
      <button class="filter-btn" data-filter="facility">Facility</button>
      <button class="filter-btn" data-filter="processing">Processing</button>
      <button class="filter-btn" data-filter="packaging">Packaging</button>
      <button class="filter-btn" data-filter="product">Products</button>
      <button class="filter-btn" data-filter="warehouse">Warehouse</button>
    </div>
  </div>

  <?php if(count($galleryItems) > 0): ?>
    <div class="gallery-grid" id="galleryGrid">
      <?php foreach($galleryItems as $index => $item): ?>
        <?php
          $image = !empty($item['image']) ? $item['image'] : 'images/bb.jpeg';
          $title = $item['title'] ?? 'Gallery Image';
          $description = $item['description'] ?? 'Ammam Rice gallery image.';
          $categoryRaw = $item['category'] ?? 'general';
          $category = normalizeGalleryCategory($categoryRaw);
          $categoryLabel = galleryCategoryLabel($categoryRaw);
        ?>
        <div class="gallery-card gallery-item <?php echo htmlspecialchars($category); ?>" data-index="<?php echo $index; ?>">
          <span class="gallery-badge"><?php echo htmlspecialchars($categoryLabel); ?></span>
          <img
            src="<?php echo htmlspecialchars($image); ?>"
            alt="<?php echo htmlspecialchars($title); ?>"
          >
          <div class="gallery-info">
            <h3><?php echo htmlspecialchars($title); ?></h3>
            <p><?php echo htmlspecialchars(mb_strimwidth($description, 0, 95, '...')); ?></p>
            <button
              class="view-btn"
              data-image="<?php echo htmlspecialchars($image); ?>"
              data-title="<?php echo htmlspecialchars($title); ?>"
              data-description="<?php echo htmlspecialchars($description); ?>"
            >
              View Image
            </button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-box">
      <h3>No Gallery Images Yet</h3>
      <p>
        Images uploaded from your admin panel will automatically appear here. Add your first gallery image to make this page come alive.
      </p>
      <a href="contact.php" class="btn btn-primary">Contact Us</a>
    </div>
  <?php endif; ?>
</section>

<section class="cta">
  <h2>Built for Admin Updates</h2>
  <p>
    This gallery page is fully connected to your admin system. Once your admin uploads images, titles, descriptions, and categories, this page updates automatically.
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

<div class="lightbox" id="lightbox">
  <div class="lightbox-content">
    <button class="close-lightbox" id="closeLightbox">&times;</button>
    <img id="lightboxImage" src="" alt="">
    <div class="lightbox-text">
      <h3 id="lightboxTitle"></h3>
      <p id="lightboxDescription"></p>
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

/* sticky header polish */
const mainHeader = document.getElementById("mainHeader");
window.addEventListener("scroll", function(){
  if(window.scrollY > 40){
    mainHeader.classList.add("scrolled");
  }else{
    mainHeader.classList.remove("scrolled");
  }
});

/* lightbox */
const lightbox = document.getElementById("lightbox");
const lightboxImage = document.getElementById("lightboxImage");
const lightboxTitle = document.getElementById("lightboxTitle");
const lightboxDescription = document.getElementById("lightboxDescription");
const closeLightbox = document.getElementById("closeLightbox");

document.querySelectorAll(".view-btn").forEach(button => {
  button.addEventListener("click", function(){
    lightboxImage.src = this.dataset.image;
    lightboxTitle.textContent = this.dataset.title;
    lightboxDescription.textContent = this.dataset.description;
    lightbox.classList.add("active");
    document.body.style.overflow = 'hidden';
  });
});

closeLightbox.addEventListener("click", function(){
  lightbox.classList.remove("active");
  document.body.style.overflow = '';
});

lightbox.addEventListener("click", function(e){
  if(e.target === lightbox){
    lightbox.classList.remove("active");
    document.body.style.overflow = '';
  }
});

document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    lightbox.classList.remove("active");
    document.body.style.overflow = '';
  }
});

/* filter */
const filterButtons = document.querySelectorAll('.filter-btn');
const galleryCards = document.querySelectorAll('.gallery-item');

filterButtons.forEach(button => {
  button.addEventListener('click', function(){
    filterButtons.forEach(btn => btn.classList.remove('active'));
    this.classList.add('active');

    const filter = this.getAttribute('data-filter');

    galleryCards.forEach((item, index) => {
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

/* reveal cards on scroll */
const revealObserver = new IntersectionObserver((entries)=>{
  entries.forEach((entry)=>{
    if(entry.isIntersecting){
      entry.target.classList.add('show');
    }
  });
},{ threshold:0.15 });

galleryCards.forEach((card, index)=>{
  card.style.transitionDelay = `${index * 0.05}s`;
  revealObserver.observe(card);
});

/* tilt hover effect */
galleryCards.forEach(card => {
  card.addEventListener('mousemove', (e) => {
    if(window.innerWidth <= 900) return;
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;
    const rotateX = ((y - centerY) / centerY) * -4;
    const rotateY = ((x - centerX) / centerX) * 4;
    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
  });

  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});

/* animated stats counter */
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