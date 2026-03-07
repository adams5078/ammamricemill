<?php
include 'includes/db.php';

$site = $conn->query("SELECT * FROM site_settings LIMIT 1")->fetch_assoc();
$team = $conn->query("SELECT * FROM team_members ORDER BY id DESC");

$site_name = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Team | <?php echo htmlspecialchars($site_name); ?></title>
<style>
:root{
  --gold:#b07a2d; --brown:#5a3e1b; --dark:#2f1f0d; --green:#6fbf3d; --light-green:#8ed957;
  --shadow:0 15px 40px rgba(0,0,0,0.12); --shadow-lg:0 25px 60px rgba(0,0,0,0.16);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;background:linear-gradient(180deg,#fcfaf5,#f6f1e8);color:#333}
header{position:sticky;top:0;z-index:1000;background:rgba(47,31,13,.92);backdrop-filter:blur(10px)}
.header-wrap{width:min(1200px,92%);margin:auto;display:flex;justify-content:space-between;align-items:center;padding:18px 0}
.logo{color:#fff;font-size:24px;font-weight:800}
nav ul{list-style:none;display:flex;gap:6px;align-items:center}
nav a{color:#fff;text-decoration:none;padding:12px 16px;border-radius:8px;transition:.3s}
nav a:hover,nav a.active{background:rgba(255,255,255,.08);color:var(--light-green)}
.hero{min-height:56vh;background:linear-gradient(rgba(0,0,0,.62),rgba(0,0,0,.48)),url('images/bb.jpeg') center/cover no-repeat;display:flex;justify-content:center;align-items:center;text-align:center;padding:40px 20px}
.hero-box{width:min(880px,92%);background:rgba(0,0,0,.16);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.12);border-radius:30px;padding:38px 26px;color:#fff;box-shadow:var(--shadow-lg)}
.hero-box h1{font-size:clamp(2.3rem,5vw,4.2rem);margin-bottom:12px}
.hero-box p{line-height:1.85}
section{width:min(1200px,92%);margin:auto;padding:90px 0}
.section-title{text-align:center;font-size:clamp(2rem,4vw,2.8rem);color:var(--brown);margin-bottom:14px}
.section-subtitle{text-align:center;max-width:760px;margin:0 auto 45px;color:#666;line-height:1.85}
.team-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:30px}
.team-card{background:#fff;border-radius:28px;overflow:hidden;box-shadow:var(--shadow);transition:.4s ease;position:relative}
.team-card::before{content:"";position:absolute;top:0;left:0;width:100%;height:4px;background:linear-gradient(90deg,var(--gold),var(--light-green));z-index:2}
.team-card:hover{transform:translateY(-12px);box-shadow:var(--shadow-lg)}
.team-image img{width:100%;height:330px;object-fit:cover;display:block}
.team-info{padding:24px;text-align:center}
.team-info h3{color:var(--brown);margin-bottom:8px;font-size:24px}
.team-info h5{color:var(--green);margin-bottom:14px;font-size:14px;letter-spacing:.6px}
.team-info p{color:#666;line-height:1.8}
.empty-state{background:#fff;border-radius:28px;padding:60px 30px;text-align:center;box-shadow:var(--shadow)}
footer{background:#1f1a14;color:#fff;padding:65px 8% 30px}
.footer-grid{width:min(1200px,92%);margin:auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:40px}
footer h3{margin-bottom:14px}
footer a{color:#bbb;text-decoration:none;display:block;margin:8px 0}
.copy{text-align:center;margin-top:30px;color:#aaa}
@media(max-width:900px){
  .header-wrap{flex-direction:column;gap:12px}
  nav ul{flex-wrap:wrap;justify-content:center}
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
    <h1>Meet Our Team</h1>
    <p>The people behind Ammam Rice Mill Limited are committed to quality, growth, innovation, and trusted service.</p>
  </div>
</section>

<section>
  <h2 class="section-title">Leadership & Management Team</h2>
  <p class="section-subtitle">Our team is made up of experienced and committed professionals working together to deliver excellence.</p>

  <?php if($team && $team->num_rows > 0): ?>
    <div class="team-grid">
      <?php while($row = $team->fetch_assoc()): ?>
        <div class="team-card">
          <div class="team-image">
            <img src="<?php echo htmlspecialchars($row['image'] ?: 'images/ceo.jpg'); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          </div>
          <div class="team-info">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <h5><?php echo htmlspecialchars(strtoupper($row['position'])); ?></h5>
            <p><?php echo htmlspecialchars($row['bio']); ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <h3>No Team Members Added Yet</h3>
      <p>When the admin adds team members, they will appear here automatically.</p>
    </div>
  <?php endif; ?>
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

</body>
</html>