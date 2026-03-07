<?php
include 'includes/db.php';

$site = $conn->query("SELECT * FROM site_settings LIMIT 1")->fetch_assoc();
$contact = $conn->query("SELECT * FROM contact_info LIMIT 1")->fetch_assoc();

$site_name = $site['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text = $site['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';

$address = $contact['address'] ?? 'Kano State, Nigeria';
$phone = $contact['phone'] ?? '+234 903 174 0606';
$email = $contact['email'] ?? 'info@ammamrice.com';
$whatsapp = $contact['whatsapp'] ?? '2349031740606';
$map_link = $contact['map_link'] ?? 'https://www.google.com/maps?q=Kano%20State%20Nigeria&output=embed';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | <?php echo htmlspecialchars($site_name); ?></title>
<style>
:root{
  --gold:#b07a2d; --brown:#5a3e1b; --dark:#2f1f0d; --green:#6fbf3d; --light-green:#8ed957;
  --shadow:0 15px 40px rgba(0,0,0,0.12); --shadow-lg:0 25px 60px rgba(0,0,0,0.16);
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;background:linear-gradient(180deg,#fbf8f2,#f7f3ec);color:#333;position:relative;}
header{position:sticky;top:0;z-index:1000;background:rgba(47,31,13,.92);backdrop-filter:blur(10px)}
.header-wrap{width:min(1200px,92%);margin:auto;display:flex;justify-content:space-between;align-items:center;padding:18px 0}
.logo{color:#fff;font-size:24px;font-weight:800}
nav ul{list-style:none;display:flex;gap:6px;align-items:center}
nav a{color:#fff;text-decoration:none;padding:12px 16px;border-radius:8px;transition:.3s}
nav a:hover,nav a.active{background:rgba(255,255,255,.08);color:var(--light-green)}
.hero{min-height:58vh;background:linear-gradient(rgba(0,0,0,.62),rgba(0,0,0,.48)),url('images/bb.jpeg') center/cover no-repeat;display:flex;justify-content:center;align-items:center;text-align:center;padding:40px 20px}
.hero-box{width:min(900px,92%);background:rgba(0,0,0,.16);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.12);border-radius:30px;padding:40px 26px;color:#fff;box-shadow:var(--shadow-lg)}
.hero-box h1{font-size:clamp(2.3rem,5vw,4.4rem);margin-bottom:12px}
.hero-box p{line-height:1.85}
section{width:min(1200px,92%);margin:auto;padding:90px 0}
.section-title{text-align:center;font-size:clamp(2rem,4vw,2.8rem);color:var(--brown);margin-bottom:14px}
.section-subtitle{text-align:center;max-width:760px;margin:0 auto 45px;color:#666;line-height:1.85}
.contact-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:30px;margin-bottom:50px}
.contact-card{background:#fff;padding:30px;border-radius:25px;box-shadow:var(--shadow);text-align:center;transition:transform .3s,box-shadow .3s;}
.contact-card:hover{transform:translateY(-8px);box-shadow:var(--shadow-lg);}
.contact-card h3{color:var(--brown);margin:10px 0}
.contact-icon{font-size:40px;color:var(--green);transition:transform .3s;}
.contact-card:hover .contact-icon{transform:scale(1.2) rotate(5deg);}
.form-box{background:#fff;padding:40px;border-radius:30px;box-shadow:var(--shadow);margin-bottom:50px;position:relative;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.form-grid input,.form-grid textarea{width:100%;padding:14px;border-radius:10px;border:1px solid #ddd;font-size:15px}
.form-grid textarea{grid-column:span 2;min-height:130px}
button{background:linear-gradient(45deg,var(--light-green),var(--green));border:none;color:#fff;padding:14px 30px;border-radius:40px;font-weight:700;cursor:pointer;margin-top:10px;transition:.3s}
button:hover{opacity:.9;transform:scale(1.02);}
.map-box{border-radius:30px;overflow:hidden;box-shadow:var(--shadow)}
.quick-actions{display:flex;gap:14px;justify-content:center;flex-wrap:wrap;margin-top:20px}
.btn{display:inline-flex;justify-content:center;align-items:center;min-width:190px;padding:14px 28px;border-radius:40px;text-decoration:none;font-weight:700;transition:.3s}
.btn-primary{background:linear-gradient(45deg,var(--light-green),var(--green));color:#fff}
.btn-outline{background:#fff;color:var(--brown);border:2px solid #dccdb8}
footer{background:#1f1a14;color:#fff;padding:65px 8% 30px}
.footer-grid{width:min(1200px,92%);margin:auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:40px}
footer h3{margin-bottom:14px}
footer a{color:#bbb;text-decoration:none;display:block;margin:8px 0}
.copy{text-align:center;margin-top:30px;color:#aaa}
#success-msg{position:absolute;top:10px;right:10px;background:#6fbf3d;color:#fff;padding:12px 18px;border-radius:25px;display:none;box-shadow:0 10px 25px rgba(0,0,0,.2);}
@media(max-width:800px){
  .header-wrap{flex-direction:column;gap:12px}
  nav ul{flex-wrap:wrap;justify-content:center}
  .form-grid{grid-template-columns:1fr}
  .form-grid textarea{grid-column:span 1}
}

/* Floating WhatsApp Bubble */
#whatsapp-bubble{
position:fixed;
bottom:25px;
right:25px;
background:#25D366;
color:#fff;
border-radius:50%;
width:60px;
height:60px;
display:flex;
justify-content:center;
align-items:center;
font-size:28px;
cursor:pointer;
box-shadow:0 10px 25px rgba(0,0,0,.2);
z-index:9999;
transition:transform .3s;
}
#whatsapp-bubble:hover{transform:scale(1.2);}
</style>
</head>
<body>

<header>
  <div class="header-wrap">
    <div class="logo"><?php echo htmlspecialchars($site_name); ?></div>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="product.php">Products</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="news.php">News</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="hero">
  <div class="hero-box">
    <h1>Contact Us</h1>
    <p>Reach out for product inquiries, distribution partnerships, and wholesale supply.</p>
  </div>
</section>

<section>
  <h2 class="section-title">Get In Touch</h2>
  <p class="section-subtitle">We are available to respond to inquiries, orders, and partnership opportunities.</p>

  <div class="contact-grid">
    <div class="contact-card">
      <div class="contact-icon">📍</div>
      <h3>Location</h3>
      <p><?php echo nl2br(htmlspecialchars($address)); ?></p>
    </div>
    <div class="contact-card">
      <div class="contact-icon">📞</div>
      <h3>Phone</h3>
      <p><?php echo htmlspecialchars($phone); ?></p>
    </div>
    <div class="contact-card">
      <div class="contact-icon">✉️</div>
      <h3>Email</h3>
      <p><?php echo htmlspecialchars($email); ?></p>
    </div>
  </div>

  <div class="form-box">
    <div id="success-msg">Message sent successfully! ✅</div>
    <form id="contactForm" action="send_message.php" method="POST">
      <div class="form-grid">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject">
        <input type="text" name="phone" placeholder="Phone Number">
        <textarea name="message" placeholder="Your Message"></textarea>
      </div>
      <button type="submit">Send Message</button>
    </form>

    <div class="quick-actions">
      <a class="btn btn-primary" href="https://wa.me/<?php echo htmlspecialchars($whatsapp); ?>" target="_blank">Chat on WhatsApp</a>
      <a class="btn btn-outline" href="mailto:<?php echo htmlspecialchars($email); ?>">Send Email</a>
    </div>
  </div>

  <div class="map-box">
    <iframe
      src="<?php echo htmlspecialchars($map_link); ?>"
      width="100%"
      height="420"
      style="border:0;"
      allowfullscreen=""
      loading="lazy">
    </iframe>
  </div>
</section>

<!-- Floating WhatsApp -->
<div id="whatsapp-bubble" onclick="window.open('https://wa.me/<?php echo htmlspecialchars($whatsapp); ?>','_blank')">💬</div>

<!-- AI Chatbot -->
<div id="ai-chatbot">
  <div id="chat-button" onclick="toggleChat()">🤖</div>
  <div id="chat-box">
    <div id="chat-header">Ammam Assistant</div>
    <div id="chat-messages"></div>
    <div id="chat-input">
      <input type="text" id="userInput" placeholder="Ask something...">
      <button onclick="sendMessage()">Send</button>
    </div>
  </div>
</div>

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

<script>
// Success message on form submission
document.getElementById('contactForm').addEventListener('submit', function(e){
  e.preventDefault();
  // Send via AJAX
  fetch(this.action, {
    method:'POST',
    body:new FormData(this)
  }).then(res=>res.text()).then(data=>{
    document.getElementById('success-msg').style.display='block';
    this.reset();
    setTimeout(()=>{document.getElementById('success-msg').style.display='none';},3500);
  });
});

// AI Chatbot functions
function toggleChat(){
  let box=document.getElementById("chat-box");
  box.style.display=box.style.display==="block"?"none":"block";
}
function addMessage(text,cls){
  let msg=document.createElement("div");
  msg.className=cls;
  msg.innerText=text;
  document.getElementById("chat-messages").appendChild(msg);
  document.getElementById("chat-messages").scrollTop=document.getElementById("chat-messages").scrollHeight;
}
function sendMessage(){
  let input=document.getElementById("userInput");
  let text=input.value;
  if(!text) return;
  addMessage(text,"msg-user");
  input.value="";
  fetch("chatbot.php",{
    method:"POST",
    headers:{"Content-Type":"application/x-www-form-urlencoded"},
    body:"message="+encodeURIComponent(text)
  }).then(res=>res.text()).then(reply=>{
    addMessage(reply,"msg-bot");
  });
}
</script>

</body>
</html>