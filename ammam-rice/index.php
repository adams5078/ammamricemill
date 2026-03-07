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

function safeFetchMany($conn, $table, $limit = 10, $orderBy = 'id DESC'){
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

$heroSlides = safeFetchMany($conn, 'hero', 10);
$products = safeFetchMany($conn, 'products', 3);
$gallery = safeFetchMany($conn, 'gallery', 4);
$news = safeFetchMany($conn, 'news', 3);

$site_name = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';
$site_logo = $site['logo'] ?? '';

$address = $contact['address'] ?? 'Kano State, Nigeria';
$phone = $contact['phone'] ?? '+234 903 174 0606';
$email = $contact['email'] ?? 'info@ammamrice.com';
$whatsapp = $contact['whatsapp'] ?? '2349031740606';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($site_name); ?></title>

<style>
:root{
  --gold:#b07a2d;
  --brown:#5a3e1b;
  --brown-deep:#3d2810;
  --dark:#24180b;
  --green:#6fbf3d;
  --light-green:#8ed957;
  --cream:#fbf7ef;
  --white:#ffffff;
  --bg:#f7f4ee;
  --text:#333333;
  --muted:#6d6a66;
  --border:#ece4d8;
  --shadow:0 15px 40px rgba(0,0,0,0.12);
  --shadow-lg:0 24px 60px rgba(0,0,0,0.18);
  --radius:24px;
  --container:min(1200px,92%);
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
  background:var(--bg);
  color:var(--text);
  overflow-x:hidden;
  line-height:1.6;
}

/* PROGRESS BAR */
.progress-bar{
  position:fixed;
  top:0;
  left:0;
  width:0%;
  height:4px;
  background:linear-gradient(90deg,var(--light-green),var(--green));
  z-index:99999;
}

/* LOADER */
#loader{
  position:fixed;
  inset:0;
  background:linear-gradient(180deg,#fcfbf8,#f4efe5);
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  z-index:99999;
  overflow:hidden;
}

.loader-wrap{
  position:relative;
  width:180px;
  height:180px;
  display:flex;
  justify-content:center;
  align-items:center;
  margin-bottom:26px;
}

.loader-ring,
.loader-ring-two{
  position:absolute;
  border-radius:50%;
}

.loader-ring{
  width:180px;
  height:180px;
  border:4px solid rgba(176,122,45,0.12);
  border-top:4px solid var(--brown);
  border-right:4px solid var(--light-green);
  animation:spinLoader 2.2s linear infinite;
}

.loader-ring-two{
  width:150px;
  height:150px;
  border:3px dashed rgba(111,191,61,0.35);
  border-top-color:var(--gold);
  border-right-color:var(--brown);
  animation:spinReverse 3s linear infinite;
}

.loader-glow{
  position:absolute;
  width:120px;
  height:120px;
  border-radius:50%;
  background:radial-gradient(circle, rgba(142,217,87,0.25), rgba(176,122,45,0.08), transparent 70%);
  animation:pulseGlow 2s ease-in-out infinite;
}

.loader-logo{
  position:absolute;
  z-index:3;
  width:76px;
  height:76px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--brown),var(--gold));
  display:flex;
  justify-content:center;
  align-items:center;
  color:white;
  font-size:28px;
  font-weight:800;
  letter-spacing:1px;
  box-shadow:0 12px 30px rgba(90,62,27,0.22);
  overflow:hidden;
}

.loader-logo img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.rice-core{
  position:absolute;
  width:92px;
  height:92px;
  z-index:2;
  animation:floatRice 2.6s ease-in-out infinite;
}

.grain{
  position:absolute;
  width:20px;
  height:34px;
  border-radius:50% 50% 45% 45%;
  background:linear-gradient(180deg,#f7efcf,#e2c676);
  box-shadow:0 4px 10px rgba(0,0,0,0.06);
}

.grain1{ top:0; left:36px; }
.grain2{ top:14px; left:12px; transform:rotate(-28deg); }
.grain3{ top:14px; right:12px; transform:rotate(28deg); }
.grain4{ top:38px; left:0; transform:rotate(-44deg); }
.grain5{ top:38px; right:0; transform:rotate(44deg); }
.grain6{ bottom:0; left:18px; transform:rotate(-18deg); }
.grain7{ bottom:0; right:18px; transform:rotate(18deg); }

.loader-title{
  color:var(--brown);
  font-size:clamp(1.2rem,2vw,1.8rem);
  font-weight:800;
  letter-spacing:.5px;
  text-align:center;
  margin-bottom:6px;
}

.loader-text{
  color:#6f6a62;
  font-size:14px;
  text-align:center;
  letter-spacing:.3px;
}

@keyframes spinLoader{
  from{transform:rotate(0deg);}
  to{transform:rotate(360deg);}
}
@keyframes spinReverse{
  from{transform:rotate(360deg);}
  to{transform:rotate(0deg);}
}
@keyframes pulseGlow{
  0%,100%{transform:scale(1);opacity:.9;}
  50%{transform:scale(1.12);opacity:.55;}
}
@keyframes floatRice{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-6px);}
}

/* FLOATING PARTICLES */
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
  opacity:0.14;
  animation:floatUp linear infinite;
}

@keyframes floatUp{
  0%{
    transform:translateY(100vh) rotate(0deg);
    opacity:0;
  }
  15%{
    opacity:.14;
  }
  100%{
    transform:translateY(-120px) rotate(180deg);
    opacity:0;
  }
}

/* HEADER */
header{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  z-index:1000;
  transition:.35s ease;
  background:transparent;
}

header.scrolled{
  background:rgba(36,24,11,0.88);
  backdrop-filter:blur(12px);
  box-shadow:0 8px 24px rgba(0,0,0,0.16);
}

.header-wrap{
  width:var(--container);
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
  gap:12px;
  min-width:0;
}

.logo-box{
  width:58px;
  height:58px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--brown),var(--gold));
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  box-shadow:0 8px 24px rgba(0,0,0,0.18);
  flex-shrink:0;
}

.logo-box img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.logo-fallback{
  color:#fff;
  font-size:20px;
  font-weight:800;
  letter-spacing:1px;
}

.logo-text{
  display:flex;
  flex-direction:column;
}

.logo{
  color:white;
  font-size:24px;
  font-weight:800;
  letter-spacing:.8px;
  line-height:1.1;
}

.logo-sub{
  color:rgba(255,255,255,0.72);
  font-size:12px;
  letter-spacing:1.4px;
  text-transform:uppercase;
  margin-top:2px;
}

nav ul{
  list-style:none;
  display:flex;
  align-items:center;
  gap:6px;
}

nav a{
  color:white;
  text-decoration:none;
  padding:12px 16px;
  display:block;
  font-weight:500;
  border-radius:10px;
  transition:.25s ease;
}

nav a:hover{
  color:var(--light-green);
  background:rgba(255,255,255,0.08);
}

/* HERO */
.hero{
  height:100vh;
  min-height:780px;
  position:relative;
  overflow:hidden;
  background:#444;
}

.slide{
  position:absolute;
  inset:0;
  background-size:cover;
  background-position:center;
  background-repeat:no-repeat;
  opacity:0;
  visibility:hidden;
  transform:scale(1.08);
  transition:opacity 1s ease, transform 8s ease, visibility 1s ease;
}

.slide.active{
  opacity:1;
  visibility:visible;
  transform:scale(1);
  z-index:2;
}

.slide::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at 50% 40%, rgba(111,191,61,0.15), transparent 28%),
    radial-gradient(circle at 15% 20%, rgba(255,255,255,0.10), transparent 18%),
    radial-gradient(circle at 85% 70%, rgba(176,122,45,0.12), transparent 16%);
  animation:heroGlow 8s ease-in-out infinite alternate;
  z-index:1;
}

@keyframes heroGlow{
  from{transform:scale(1) translateY(0);}
  to{transform:scale(1.05) translateY(-12px);}
}

.overlay{
  position:absolute;
  inset:0;
  background:
    linear-gradient(rgba(0,0,0,0.72), rgba(0,0,0,0.50)),
    linear-gradient(to right, rgba(0,0,0,0.22), rgba(0,0,0,0.10));
  z-index:1;
}

.hero-lines{
  position:absolute;
  inset:0;
  z-index:2;
  pointer-events:none;
  opacity:.22;
  background-image:
    linear-gradient(to right, rgba(255,255,255,.08) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255,255,255,.06) 1px, transparent 1px);
  background-size:120px 120px;
  mask-image:linear-gradient(to bottom, rgba(0,0,0,1), rgba(0,0,0,0));
}

.hero-orb{
  position:absolute;
  border-radius:50%;
  filter:blur(8px);
  z-index:2;
  pointer-events:none;
}

.hero-orb.one{
  width:220px;
  height:220px;
  top:18%;
  left:8%;
  background:radial-gradient(circle, rgba(142,217,87,0.18), transparent 70%);
  animation:orbFloat 10s ease-in-out infinite;
}

.hero-orb.two{
  width:280px;
  height:280px;
  bottom:10%;
  right:10%;
  background:radial-gradient(circle, rgba(176,122,45,0.15), transparent 70%);
  animation:orbFloat 12s ease-in-out infinite reverse;
}

@keyframes orbFloat{
  0%,100%{transform:translateY(0) translateX(0);}
  50%{transform:translateY(-18px) translateX(12px);}
}

.hero-content{
  position:absolute;
  top:52%;
  left:50%;
  transform:translate(-50%,-50%);
  text-align:center;
  color:white;
  width:min(940px,92%);
  z-index:3;
  padding:46px 34px;
  border-radius:32px;
  background:rgba(12,12,12,0.16);
  backdrop-filter:blur(12px);
  border:1px solid rgba(255,255,255,0.14);
  box-shadow:0 20px 60px rgba(0,0,0,0.24);
  animation:heroFadeCard 1s ease;
}

.hero-badge{
  display:inline-block;
  background:rgba(255,255,255,0.14);
  border:1px solid rgba(255,255,255,0.20);
  padding:11px 22px;
  border-radius:40px;
  margin-bottom:18px;
  font-size:14px;
  font-weight:600;
  letter-spacing:.3px;
  animation:floatBadge 3s ease-in-out infinite;
}

@keyframes floatBadge{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-6px);}
}

.hero-content h1{
  font-size:clamp(2.8rem,6vw,5.5rem);
  line-height:1.02;
  margin-bottom:18px;
  font-weight:800;
  letter-spacing:-1px;
  text-shadow:0 10px 30px rgba(0,0,0,0.40);
  animation:heroTextIn 1s ease;
}

.hero-content p{
  font-size:clamp(1rem,2vw,1.22rem);
  max-width:760px;
  margin:0 auto 34px;
  color:#f1f1f1;
  line-height:1.95;
  animation:heroTextIn 1.2s ease;
}

.hero-buttons{
  display:flex;
  justify-content:center;
  gap:16px;
  flex-wrap:wrap;
  animation:heroTextIn 1.4s ease;
}

.btn{
  background:linear-gradient(45deg,var(--light-green),var(--green));
  padding:15px 32px;
  border-radius:40px;
  color:white;
  text-decoration:none;
  font-weight:700;
  transition:.3s ease;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:190px;
  box-shadow:0 14px 30px rgba(111,191,61,0.28);
  position:relative;
  overflow:hidden;
}

.btn::before{
  content:"";
  position:absolute;
  top:0;
  left:-120%;
  width:120%;
  height:100%;
  background:linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
  transition:.8s ease;
}

.btn:hover::before{
  left:120%;
}

.btn:hover{
  transform:translateY(-4px) scale(1.03);
  box-shadow:0 18px 40px rgba(111,191,61,0.32);
}

.hero-scroll{
  position:absolute;
  bottom:28px;
  left:50%;
  transform:translateX(-50%);
  z-index:4;
  color:white;
  font-size:13px;
  letter-spacing:.4px;
  text-align:center;
}

.hero-scroll span{
  display:block;
  width:28px;
  height:45px;
  border:2px solid rgba(255,255,255,0.65);
  border-radius:20px;
  margin:0 auto 8px;
  position:relative;
}

.hero-scroll span::before{
  content:"";
  position:absolute;
  top:8px;
  left:50%;
  width:5px;
  height:10px;
  border-radius:10px;
  background:white;
  transform:translateX(-50%);
  animation:scrollMouse 1.8s infinite;
}

@keyframes scrollMouse{
  0%{opacity:1;transform:translateX(-50%) translateY(0);}
  100%{opacity:0;transform:translateX(-50%) translateY(14px);}
}

@keyframes heroTextIn{
  from{opacity:0;transform:translateY(30px);}
  to{opacity:1;transform:translateY(0);}
}

@keyframes heroFadeCard{
  from{opacity:0;transform:translate(-50%,-46%);}
  to{opacity:1;transform:translate(-50%,-50%);}
}

/* GENERIC */
section{
  position:relative;
  z-index:2;
}

.container{
  width:var(--container);
  margin:auto;
}

.section-block{
  padding:110px 0;
}

.reveal{
  opacity:0;
  transform:translateY(50px);
  transition:1s ease;
}

.reveal.active{
  opacity:1;
  transform:translateY(0);
}

.section-title{
  font-size:clamp(2rem,4vw,2.9rem);
  color:var(--brown);
  text-align:center;
  margin-bottom:14px;
}

.section-subtitle{
  text-align:center;
  max-width:760px;
  margin:0 auto 46px;
  color:var(--muted);
  line-height:1.85;
}

.section-head{
  display:flex;
  justify-content:space-between;
  align-items:end;
  gap:20px;
  margin-bottom:40px;
  flex-wrap:wrap;
}

.section-link{
  color:var(--brown);
  text-decoration:none;
  font-weight:700;
  border-bottom:2px solid rgba(176,122,45,0.3);
  padding-bottom:4px;
  transition:.25s ease;
}

.section-link:hover{
  color:var(--green);
  border-color:var(--green);
}

/* ABOUT PREVIEW */
.about-preview{
  background:linear-gradient(180deg,#fffaf1,#fff);
}

.about-box{
  background:white;
  border-radius:30px;
  box-shadow:var(--shadow);
  padding:46px;
  display:grid;
  grid-template-columns:1.08fr .92fr;
  gap:36px;
  align-items:center;
  overflow:hidden;
  position:relative;
}

.about-box::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at top right, rgba(176,122,45,0.07), transparent 26%),
    radial-gradient(circle at bottom left, rgba(111,191,61,0.08), transparent 22%);
  pointer-events:none;
}

.about-text,
.about-image{
  position:relative;
  z-index:1;
}

.about-text h3{
  color:var(--brown);
  font-size:34px;
  margin-bottom:16px;
}

.about-text p{
  color:#555;
  line-height:1.95;
  margin-bottom:18px;
}

.about-image{
  position:relative;
}

.about-image img{
  width:100%;
  border-radius:24px;
  display:block;
  box-shadow:0 15px 35px rgba(0,0,0,.14);
  transition:.5s ease;
}

.about-box:hover .about-image img{
  transform:scale(1.03);
}

.about-image::after{
  content:"";
  position:absolute;
  width:130px;
  height:130px;
  right:-12px;
  bottom:-12px;
  background:linear-gradient(135deg,var(--gold),var(--light-green));
  border-radius:24px;
  opacity:.20;
  z-index:-1;
}

/* STATS */
.stats-strip{
  margin-top:30px;
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:18px;
}

.stat-box{
  background:#fcfaf6;
  border:1px solid var(--border);
  border-radius:20px;
  padding:20px;
  text-align:center;
  transition:.3s ease;
}

.stat-box:hover{
  transform:translateY(-6px);
  box-shadow:0 12px 24px rgba(0,0,0,.08);
}

.stat-box h4{
  color:var(--brown);
  font-size:30px;
  margin-bottom:6px;
}

.stat-box p{
  color:var(--muted);
  font-size:14px;
}

/* PRODUCTS */
.products{
  background:white;
}

.product-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(270px,1fr));
  gap:30px;
}

.product-card{
  background:white;
  border-radius:28px;
  overflow:hidden;
  box-shadow:var(--shadow);
  transition:.35s ease;
  position:relative;
  border:1px solid #f1eadf;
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

.product-card:hover{
  transform:translateY(-12px) rotateX(2deg);
  box-shadow:var(--shadow-lg);
}

.product-image{
  background:linear-gradient(180deg,#fff,#f8f3ea);
  padding:18px;
  position:relative;
  overflow:hidden;
}

.product-image::after{
  content:"";
  position:absolute;
  top:-120%;
  left:-20%;
  width:140%;
  height:200%;
  background:linear-gradient(120deg, transparent, rgba(255,255,255,.34), transparent);
  transform:rotate(20deg);
  transition:.8s ease;
}

.product-card:hover .product-image::after{
  top:120%;
}

.product-image img{
  width:100%;
  height:280px;
  object-fit:contain;
  display:block;
  transition:.45s ease;
}

.product-card:hover .product-image img{
  transform:scale(1.08);
}

.product-info{
  padding:24px;
  text-align:center;
}

.product-info h3{
  color:var(--brown);
  margin-bottom:10px;
  font-size:24px;
}

.product-info p{
  color:var(--muted);
  line-height:1.85;
  margin-bottom:18px;
  min-height:88px;
}

.product-card .btn{
  min-width:auto;
  padding:12px 22px;
}

/* PARALLAX */
.parallax{
  min-height:420px;
  background:
    linear-gradient(rgba(0,0,0,0.50),rgba(0,0,0,0.50)),
    url('images/rice-field.jpg') center/cover fixed;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
  color:white;
}

.parallax-content{
  width:min(900px,92%);
}

.parallax h2{
  font-size:clamp(2rem,4vw,3.3rem);
  margin-bottom:12px;
  font-weight:800;
}

.parallax p{
  max-width:720px;
  margin:auto;
  font-size:1.05rem;
  line-height:1.9;
  color:#f0f0f0;
}

/* GALLERY */
.gallery{
  background:#fff;
}

.gallery-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:24px;
}

.gallery-item{
  position:relative;
  overflow:hidden;
  border-radius:20px;
  box-shadow:var(--shadow);
  cursor:pointer;
}

.gallery-item img{
  width:100%;
  height:260px;
  object-fit:cover;
  display:block;
  transition:.55s ease;
}

.gallery-item:hover img{
  transform:scale(1.10);
}

.gallery-item::after{
  content:"View Image";
  position:absolute;
  inset:auto 0 0 0;
  padding:18px;
  color:white;
  font-weight:700;
  background:linear-gradient(to top, rgba(0,0,0,0.78), rgba(0,0,0,0.06));
}

/* NEWS */
.news{
  background:#faf6ef;
}

.news-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(290px,1fr));
  gap:28px;
}

.news-card{
  background:white;
  border-radius:22px;
  overflow:hidden;
  box-shadow:var(--shadow);
  transition:.35s ease;
  border:1px solid #efe6da;
}

.news-card:hover{
  transform:translateY(-10px);
  box-shadow:var(--shadow-lg);
}

.news-card img{
  width:100%;
  height:220px;
  object-fit:cover;
  display:block;
  transition:.45s ease;
}

.news-card:hover img{
  transform:scale(1.04);
}

.news-content{
  padding:24px;
}

.news-tag{
  display:inline-block;
  margin-bottom:12px;
  padding:8px 12px;
  border-radius:20px;
  background:#f4f8ef;
  color:var(--green);
  font-size:12px;
  font-weight:700;
  letter-spacing:.4px;
}

.news-content h3{
  color:var(--brown);
  margin-bottom:12px;
  font-size:24px;
}

.news-content p{
  color:var(--muted);
  line-height:1.85;
  margin-bottom:16px;
}

/* FOOTER */
footer{
  background:#1f1a14;
  color:white;
  padding:68px 8% 30px;
  position:relative;
  z-index:2;
}

.footer-grid{
  width:var(--container);
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:40px;
}

footer h3{
  margin-bottom:14px;
  font-size:20px;
}

footer p,
footer a{
  color:#bbb;
  line-height:1.9;
}

footer a{
  text-decoration:none;
  display:block;
  margin:6px 0;
  transition:.25s ease;
}

footer a:hover{
  color:var(--light-green);
  transform:translateX(4px);
}

.copy{
  text-align:center;
  margin-top:32px;
  color:#8f8a82;
  font-size:14px;
}

/* WHATSAPP */
.whatsapp{
  position:fixed;
  bottom:22px;
  right:22px;
  background:#25D366;
  color:white;
  width:58px;
  height:58px;
  display:flex;
  justify-content:center;
  align-items:center;
  border-radius:50%;
  font-size:24px;
  text-decoration:none;
  z-index:999;
  box-shadow:0 10px 25px rgba(0,0,0,0.22);
  animation:pulse 2s infinite;
}

@keyframes pulse{
  0%{ box-shadow:0 0 0 0 rgba(37,211,102,0.55); }
  70%{ box-shadow:0 0 0 18px rgba(37,211,102,0); }
  100%{ box-shadow:0 0 0 0 rgba(37,211,102,0); }
}

/* LIGHTBOX */
.lightbox{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.88);
  display:none;
  justify-content:center;
  align-items:center;
  z-index:99999;
  padding:20px;
}

.lightbox.active{
  display:flex;
}

.lightbox img{
  max-width:95%;
  max-height:85vh;
  border-radius:16px;
  box-shadow:0 20px 50px rgba(0,0,0,0.35);
}

.close-lightbox{
  position:absolute;
  top:20px;
  right:25px;
  background:rgba(255,255,255,0.12);
  color:white;
  border:none;
  width:46px;
  height:46px;
  border-radius:50%;
  font-size:28px;
  cursor:pointer;
}

/* RESPONSIVE */
@media (max-width:980px){
  .header-wrap{
    flex-direction:column;
    gap:12px;
  }

  nav ul{
    flex-wrap:wrap;
    justify-content:center;
  }

  .about-box{
    grid-template-columns:1fr;
  }

  .stats-strip{
    grid-template-columns:1fr;
  }

  .parallax{
    background-attachment:scroll;
  }

  .brand{
    flex-direction:column;
    text-align:center;
  }

  .logo-text{
    align-items:center;
  }
}

@media (max-width:600px){
  .hero{
    min-height:700px;
  }

  .hero-content{
    padding:28px 18px;
    border-radius:22px;
  }

  .hero-buttons{
    flex-direction:column;
    align-items:center;
  }

  .btn{
    width:92%;
    max-width:330px;
    text-align:center;
  }

  .section-block{
    padding:84px 0;
  }

  .logo{
    font-size:20px;
  }

  .logo-box{
    width:52px;
    height:52px;
  }
}
</style>
</head>
<body>

<div class="progress-bar" id="progressBar"></div>

<div id="loader">
  <div class="loader-wrap">
    <div class="loader-ring"></div>
    <div class="loader-ring loader-ring-two"></div>

    <div class="rice-core">
      <div class="grain grain1"></div>
      <div class="grain grain2"></div>
      <div class="grain grain3"></div>
      <div class="grain grain4"></div>
      <div class="grain grain5"></div>
      <div class="grain grain6"></div>
      <div class="grain grain7"></div>
    </div>

    <div class="loader-logo">
      <?php if(!empty($site_logo)): ?>
        <img src="<?php echo htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($site_name); ?>">
      <?php else: ?>
        AR
      <?php endif; ?>
    </div>
    <div class="loader-glow"></div>
  </div>

  <h2 class="loader-title"><?php echo htmlspecialchars($site_name); ?></h2>
  <p class="loader-text">Premium Rice • Trusted Quality • Modern Processing</p>
</div>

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

<header id="mainHeader">
  <div class="header-wrap">
    <div class="brand">
      <div class="logo-box">
        <?php if(!empty($site_logo)): ?>
          <img src="<?php echo htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($site_name); ?>">
        <?php else: ?>
          <span class="logo-fallback">AR</span>
        <?php endif; ?>
      </div>
      <div class="logo-text">
        <div class="logo"><?php echo htmlspecialchars($site_name); ?></div>
        <div class="logo-sub">Premium Rice Company</div>
      </div>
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
  </div>
</header>

<section class="hero" id="home">
  <div class="hero-lines"></div>
  <div class="hero-orb one"></div>
  <div class="hero-orb two"></div>

  <?php if(count($heroSlides) > 0): ?>
    <?php foreach($heroSlides as $index => $slide): ?>
      <?php
        $heroImage = !empty($slide['image']) ? $slide['image'] : 'images/bb.jpeg';
        $heroTitle = $slide['title'] ?? 'Premium Nigerian Rice';
        $heroSubtitle = $slide['subtitle'] ?? 'Trusted quality and modern processing';
        $heroButton1 = $slide['button1_text'] ?? 'Explore Products';
        $heroButton1Link = $slide['button1_link'] ?? 'product.php';
      ?>
      <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image:url('<?php echo htmlspecialchars($heroImage); ?>');">
        <div class="overlay"></div>
        <div class="hero-content">
          <div class="hero-badge">Premium Nigerian Rice • Trusted Quality • Modern Processing</div>
          <h1><?php echo htmlspecialchars($heroTitle); ?></h1>
          <p><?php echo htmlspecialchars($heroSubtitle); ?></p>
          <div class="hero-buttons">
            <a class="btn" href="<?php echo htmlspecialchars($heroButton1Link); ?>"><?php echo htmlspecialchars($heroButton1); ?></a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="slide active" style="background-image:url('images/bb.jpeg');">
      <div class="overlay"></div>
      <div class="hero-content">
        <div class="hero-badge">Premium Nigerian Rice • Trusted Quality • Modern Processing</div>
        <h1>Premium Nigerian Rice for Every Home</h1>
        <p>Extra long grain premium parboiled rice processed with modern standards and delivered across Nigeria.</p>
        <div class="hero-buttons">
          <a class="btn" href="product.php">Explore Products</a>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="hero-scroll">
    <span></span>
    Scroll Down
  </div>
</section>

<section class="about-preview section-block reveal">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title" style="text-align:left;margin-bottom:10px;">About Us</h2>
        <p class="section-subtitle" style="text-align:left;margin:0;max-width:620px;">
          A trusted rice brand focused on premium processing, clean packaging, reliable service, and long-term customer confidence.
        </p>
      </div>
      <a href="about.php" class="section-link">Learn More About Us</a>
    </div>

    <div class="about-box">
      <div class="about-text">
        <h3>Building Trust Through Quality</h3>
        <p>
          Ammam Rice Mill Limited is committed to producing premium rice that meets the expectations of families, retailers, distributors, and bulk buyers across Nigeria.
        </p>
        <p>
          We combine modern processing standards, strong hygiene culture, careful packaging, and dependable service to deliver a product customers can trust.
        </p>
        <a href="about.php" class="btn">Read More</a>

        <div class="stats-strip">
          <div class="stat-box">
            <h4>Premium</h4>
            <p>Quality Processing</p>
          </div>
          <div class="stat-box">
            <h4>Trusted</h4>
            <p>Customer Service</p>
          </div>
          <div class="stat-box">
            <h4>Reliable</h4>
            <p>Nationwide Supply</p>
          </div>
        </div>
      </div>

      <div class="about-image">
        <img src="images/bb.jpeg" alt="Ammam Rice Facility">
      </div>
    </div>
  </div>
</section>

<section class="products section-block reveal">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title" style="text-align:left;margin-bottom:10px;">Featured Products</h2>
        <p class="section-subtitle" style="text-align:left;margin:0;max-width:620px;">
          Discover premium rice options prepared for homes, retailers, and wholesale supply.
        </p>
      </div>
      <a href="product.php" class="section-link">View All Products</a>
    </div>

    <div class="product-grid">
      <?php if(count($products) > 0): ?>
        <?php foreach($products as $row): ?>
          <div class="product-card">
            <div class="product-image">
              <img src="<?php echo htmlspecialchars($row['image'] ?: 'images/ricebag.png'); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            </div>
            <div class="product-info">
              <h3><?php echo htmlspecialchars($row['title']); ?></h3>
              <p><?php echo htmlspecialchars(mb_strimwidth($row['description'] ?? '', 0, 120, '...')); ?></p>
              <a href="product.php" class="btn">View Product</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="product-card">
          <div class="product-image"><img src="images/ricebag.png" alt="Rice"></div>
          <div class="product-info">
            <h3>No Products Yet</h3>
            <p>Products added by admin will show here automatically.</p>
            <a href="product.php" class="btn">Go to Products</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="parallax">
  <div class="parallax-content">
    <h2>Premium Quality Rice From Kano State</h2>
    <p>
      Clean packaging, dependable service, and modern processing standards designed to serve homes, retailers, and distributors with confidence.
    </p>
  </div>
</section>

<section class="gallery section-block reveal">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title" style="text-align:left;margin-bottom:10px;">Our Gallery</h2>
        <p class="section-subtitle" style="text-align:left;margin:0;max-width:620px;">
          A quick visual look at our facility, product presentation, and operating environment.
        </p>
      </div>
      <a href="gallery.php" class="section-link">Open Full Gallery</a>
    </div>

    <div class="gallery-grid">
      <?php if(count($gallery) > 0): ?>
        <?php foreach($gallery as $row): ?>
          <div class="gallery-item">
            <img src="<?php echo htmlspecialchars($row['image'] ?: 'images/bb.jpeg'); ?>" alt="Gallery Image">
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="gallery-item"><img src="images/bb.jpeg" alt="Gallery"></div>
        <div class="gallery-item"><img src="images/bb.jpeg" alt="Gallery"></div>
        <div class="gallery-item"><img src="images/bb.jpeg" alt="Gallery"></div>
        <div class="gallery-item"><img src="images/bb.jpeg" alt="Gallery"></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="news section-block reveal">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title" style="text-align:left;margin-bottom:10px;">Latest News</h2>
        <p class="section-subtitle" style="text-align:left;margin:0;max-width:620px;">
          Recent updates, announcements, and important company developments from Ammam Rice Mill Limited.
        </p>
      </div>
      <a href="news.php" class="section-link">Read All News</a>
    </div>

    <div class="news-grid">
      <?php if(count($news) > 0): ?>
        <?php foreach($news as $row): ?>
          <div class="news-card">
            <img src="<?php echo htmlspecialchars($row['image'] ?: 'images/bb.jpeg'); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            <div class="news-content">
              <span class="news-tag">Company Update</span>
              <h3><?php echo htmlspecialchars($row['title']); ?></h3>
              <p><?php echo htmlspecialchars(mb_strimwidth(($row['content'] ?? $row['description'] ?? ''), 0, 120, '...')); ?></p>
              <a href="news.php" class="section-link">Read More</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="news-card">
          <img src="images/bb.jpeg" alt="News">
          <div class="news-content">
            <span class="news-tag">Update</span>
            <h3>No News Yet</h3>
            <p>News posts added by admin will show here automatically.</p>
            <a href="news.php" class="section-link">Visit News Page</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<footer>
  <div class="footer-grid">
    <div>
      <h3>Ammam Rice</h3>
      <p>Delivering premium rice across Nigeria with trusted quality, clean packaging, and modern processing standards.</p>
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

<a class="whatsapp" href="https://wa.me/<?php echo htmlspecialchars($whatsapp); ?>" target="_blank">💬</a>

<div class="lightbox" id="lightbox">
  <button class="close-lightbox" id="closeLightbox">&times;</button>
  <img id="lightboxImage" src="" alt="">
</div>

<script>
window.addEventListener("load", function(){
  const loader = document.getElementById("loader");
  setTimeout(() => {
    loader.style.opacity = "0";
    loader.style.visibility = "hidden";
    loader.style.transition = "opacity 0.7s ease, visibility 0.7s ease";
  }, 1500);
});

const header = document.getElementById("mainHeader");
window.addEventListener("scroll", function(){
  if(window.scrollY > 50){
    header.classList.add("scrolled");
  }else{
    header.classList.remove("scrolled");
  }
});

const progressBar = document.getElementById("progressBar");
window.addEventListener("scroll", function(){
  const scrollTop = window.scrollY;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;
  const progress = (scrollTop / docHeight) * 100;
  progressBar.style.width = progress + "%";
});

const slides = document.querySelectorAll(".slide");
let index = 0;

function slideShow(){
  if(slides.length <= 1) return;
  slides.forEach(slide => slide.classList.remove("active"));
  index = (index + 1) % slides.length;
  slides[index].classList.add("active");
}
setInterval(slideShow, 5500);

function reveal(){
  document.querySelectorAll(".reveal").forEach(el => {
    const windowHeight = window.innerHeight;
    const elementTop = el.getBoundingClientRect().top;
    const visible = 100;
    if(elementTop < windowHeight - visible){
      el.classList.add("active");
    }
  });
}
window.addEventListener("scroll", reveal);
reveal();

const galleryImages = document.querySelectorAll(".gallery-item img");
const lightbox = document.getElementById("lightbox");
const lightboxImage = document.getElementById("lightboxImage");
const closeLightbox = document.getElementById("closeLightbox");

galleryImages.forEach(img => {
  img.addEventListener("click", function(){
    lightbox.classList.add("active");
    lightboxImage.src = this.src;
    lightboxImage.alt = this.alt;
  });
});

closeLightbox.addEventListener("click", function(){
  lightbox.classList.remove("active");
});

lightbox.addEventListener("click", function(e){
  if(e.target === lightbox){
    lightbox.classList.remove("active");
  }
});

document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    lightbox.classList.remove("active");
  }
});
</script>

</body>
</html>