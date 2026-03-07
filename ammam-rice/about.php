<?php
include 'includes/db.php';

$about = $conn->query("SELECT * FROM about_content LIMIT 1")->fetch_assoc();
$site = $conn->query("SELECT * FROM site_settings LIMIT 1")->fetch_assoc();

$site_name = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';

$section_title = $about['section_title'] ?? 'Who We Are';
$section_subtitle = $about['section_subtitle'] ?? 'Ammam Rice Mill Limited stands for quality, excellence, and dependable service in the rice processing industry.';
$story_title = $about['story_title'] ?? 'Building Trust Through Quality';
$story_content = $about['story_content'] ?? 'Ammam Rice Mill Limited is dedicated to producing premium parboiled rice that meets the expectations of homes, retailers, distributors, and bulk buyers.';
$story_image = $about['story_image'] ?? 'images/bb.jpeg';
$ceo_name = $about['ceo_name'] ?? 'CEO Name Here';
$ceo_position = $about['ceo_position'] ?? 'Chief Executive Officer';
$ceo_message = $about['ceo_message'] ?? 'Under the leadership of our CEO, Ammam Rice Mill Limited continues to grow as a trusted brand focused on premium quality rice, operational excellence, and customer satisfaction.';
$ceo_image = $about['ceo_image'] ?? 'images/ceo.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | <?php echo htmlspecialchars($site_name); ?></title>
<style>
:root{
  --gold:#b07a2d; --brown:#5a3e1b; --dark:#2f1f0d; --green:#6fbf3d; --light-green:#8ed957;
  --shadow:0 15px 40px rgba(0,0,0,0.12); --shadow-lg:0 25px 60px rgba(0,0,0,0.16);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;background:linear-gradient(180deg,#fbf8f2,#f7f3ec);color:#333;overflow-x:hidden}
header{position:sticky;top:0;z-index:1000;background:rgba(47,31,13,.92);backdrop-filter:blur(10px)}
.header-wrap{width:min(1200px,92%);margin:auto;display:flex;justify-content:space-between;align-items:center;padding:18px 0}
.logo{color:#fff;font-size:24px;font-weight:800}
nav ul{list-style:none;display:flex;gap:6px;align-items:center}
nav a{color:#fff;text-decoration:none;padding:12px 16px;border-radius:8px;transition:.3s}
nav a:hover,nav a.active{background:rgba(255,255,255,.08);color:var(--light-green)}
.hero{min-height:72vh;background:linear-gradient(rgba(0,0,0,.62),rgba(0,0,0,.48)),url('<?php echo htmlspecialchars($story_image); ?>') center/cover no-repeat;display:flex;justify-content:center;align-items:center;text-align:center;padding:40px 20px;position:relative}
.hero-box{width:min(920px,92%);background:rgba(0,0,0,.18);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.12);border-radius:30px;padding:42px 28px;color:#fff;box-shadow:var(--shadow-lg)}
.hero-badge{display:inline-block;padding:10px 20px;border-radius:30px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.16);margin-bottom:16px}
.hero h1{font-size:clamp(2.4rem,5vw,4.7rem);margin-bottom:14px}
.hero p{max-width:760px;margin:auto;line-height:1.9}
section{width:min(1200px,92%);margin:auto;padding:90px 0}
.section-title{text-align:center;font-size:clamp(2rem,4vw,2.8rem);color:var(--brown);margin-bottom:14px}
.section-subtitle{text-align:center;max-width:760px;margin:0 auto 45px;color:#666;line-height:1.85}
.story-box,.ceo-box{background:#fff;border-radius:30px;box-shadow:var(--shadow);padding:42px;display:grid;gap:36px;align-items:center}
.story-box{grid-template-columns:1.2fr .8fr}
.ceo-box{grid-template-columns:.9fr 1.1fr;background:linear-gradient(135deg,#fff,#fbf7ef)}
.story-text h3,.ceo-text h2{color:var(--brown);margin-bottom:14px}
.story-text h3{font-size:32px}
.story-text p,.ceo-text p{line-height:1.95;color:#555;margin-bottom:16px}
.story-image img,.ceo-image img{width:100%;display:block;border-radius:24px;box-shadow:0 15px 35px rgba(0,0,0,.14)}
.ceo-image img{min-height:440px;object-fit:cover}
.ceo-text small{display:inline-block;margin-bottom:12px;color:var(--green);font-weight:700;letter-spacing:.8px}
.ceo-text h4{margin-bottom:16px;color:#444}
.values{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:28px}
.value-card{background:#fff;border-radius:24px;padding:30px 24px;box-shadow:var(--shadow);position:relative}
.value-card::before{content:"";position:absolute;top:0;left:0;width:100%;height:4px;background:linear-gradient(90deg,var(--gold),var(--light-green))}
.value-icon{width:72px;height:72px;border-radius:50%;display:flex;justify-content:center;align-items:center;margin-bottom:18px;font-size:30px;background:linear-gradient(135deg,#f6ebca,#f0d798)}
.value-card h3{color:var(--brown);margin-bottom:10px}
.value-card p{line-height:1.8;color:#666}
.btn-wrap{display:flex;gap:14px;flex-wrap:wrap}
.btn{display:inline-flex;justify-content:center;align-items:center;min-width:190px;padding:14px 28px;border-radius:40px;text-decoration:none;font-weight:700;transition:.3s}
.btn-primary{background:linear-gradient(45deg,var(--light-green),var(--green));color:#fff}
.btn-outline{border:2px solid #d8ccb9;color:var(--brown);background:#fff}
.btn:hover{transform:translateY(-4px)}
footer{background:#1f1a14;color:#fff;padding:65px 8% 30px}
.footer-grid{width:min(1200px,92%);margin:auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:40px}
footer h3{margin-bottom:14px}
footer a{color:#bbb;text-decoration:none;display:block;margin:8px 0}
.copy{text-align:center;margin-top:30px;color:#aaa}
.reveal{opacity:0;transform:translateY(50px);transition:.9s ease}
.reveal.active{opacity:1;transform:translateY(0)}
@media(max-width:900px){
  .header-wrap{flex-direction:column;gap:12px}
  nav ul{flex-wrap:wrap;justify-content:center}
  .story-box,.ceo-box{grid-template-columns:1fr}
  .ceo-image img{min-height:auto}
}
@media(max-width:600px){
  .story-box,.ceo-box{padding:26px 20px}
  .btn-wrap{flex-direction:column}
  .btn{width:100%}
}
</style>
</head>
<body>

<header>
  <div class="header-wrap">
    <div class="logo"><?php echo htmlspecialchars($site_name); ?></div>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php" class="active">About</a></li>
        <li><a href="product.php">Products</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="news.php">News</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="hero-box">
    <div class="hero-badge">Our Story • Our Vision • Our Leadership</div>
    <h1>About <?php echo htmlspecialchars($site_name); ?></h1>
    <p><?php echo htmlspecialchars($section_subtitle); ?></p>
  </div>
</section>

<section class="reveal">
  <h2 class="section-title"><?php echo htmlspecialchars($section_title); ?></h2>
  <p class="section-subtitle"><?php echo htmlspecialchars($section_subtitle); ?></p>

  <div class="story-box">
    <div class="story-text">
      <h3><?php echo htmlspecialchars($story_title); ?></h3>
      <p><?php echo nl2br(htmlspecialchars($story_content)); ?></p>
    </div>
    <div class="story-image">
      <img src="<?php echo htmlspecialchars($story_image); ?>" alt="About Image">
    </div>
  </div>
</section>

<section class="reveal">
  <h2 class="section-title">Our Core Values</h2>
  <p class="section-subtitle">Our business is built on values that define how we serve customers and grow with confidence.</p>

  <div class="values">
    <div class="value-card">
      <div class="value-icon">🌾</div>
      <h3>Quality</h3>
      <p>We maintain strong processing and packaging standards to deliver rice our customers can trust.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">🏭</div>
      <h3>Innovation</h3>
      <p>We embrace modern systems and efficient operations to improve output, consistency, and customer value.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">🤝</div>
      <h3>Integrity</h3>
      <p>We build lasting customer relationships through honesty, professionalism, and dependable service.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">🚚</div>
      <h3>Reliability</h3>
      <p>We aim to serve homes, retailers, and distributors with a dependable supply chain and responsive service.</p>
    </div>
  </div>
</section>

<section class="reveal">
  <h2 class="section-title">Leadership</h2>
  <p class="section-subtitle">Meet the leadership behind the vision and growth of the company.</p>

  <div class="ceo-box">
    <div class="ceo-image">
      <img src="<?php echo htmlspecialchars($ceo_image); ?>" alt="<?php echo htmlspecialchars($ceo_name); ?>">
    </div>
    <div class="ceo-text">
      <small><?php echo htmlspecialchars(strtoupper($ceo_position)); ?></small>
      <h2><?php echo htmlspecialchars($ceo_name); ?></h2>
      <h4>Leading with vision, excellence, and commitment</h4>
      <p><?php echo nl2br(htmlspecialchars($ceo_message)); ?></p>
      <div class="btn-wrap">
        <a href="team.php" class="btn btn-primary">View Team Members</a>
        <a href="contact.php" class="btn btn-outline">Contact Management</a>
      </div>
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
      <p>Kano State Nigeria</p>
      <p>+234 903 174 0606</p>
      <p>info@ammamrice.com</p>
    </div>
  </div>
  <div class="copy"><?php echo htmlspecialchars($footer_text); ?></div>
</footer>

<script>
function revealOnScroll(){
  document.querySelectorAll('.reveal').forEach(el=>{
    if(el.getBoundingClientRect().top < window.innerHeight - 100){
      el.classList.add('active');
    }
  });
}
window.addEventListener('scroll', revealOnScroll);
revealOnScroll();
</script>

</body>
</html>