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

/* ENSURE office_hours COLUMN EXISTS */
$checkOfficeHours = $conn->query("SHOW COLUMNS FROM contact_info LIKE 'office_hours'");
if($checkOfficeHours && $checkOfficeHours->num_rows == 0){
    $conn->query("ALTER TABLE contact_info ADD COLUMN office_hours VARCHAR(255) NULL AFTER map_link");
}

/* GET CURRENT CONTACT INFO */
$contact = null;
$result = $conn->query("SELECT * FROM contact_info ORDER BY id DESC LIMIT 1");
if($result && $result->num_rows > 0){
    $contact = $result->fetch_assoc();
}

/* HANDLE SAVE */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $map_link = trim($_POST['map_link'] ?? '');
    $office_hours = trim($_POST['office_hours'] ?? '');

    if($address === '' || $phone === '' || $email === ''){
        $error = "Address, phone, and email are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";
    } else {
        if($contact){
            $stmt = $conn->prepare("UPDATE contact_info SET address=?, phone=?, email=?, whatsapp=?, map_link=?, office_hours=? WHERE id=?");
            $stmt->bind_param("ssssssi", $address, $phone, $email, $whatsapp, $map_link, $office_hours, $contact['id']);
        } else {
            $stmt = $conn->prepare("INSERT INTO contact_info (address, phone, email, whatsapp, map_link, office_hours) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $address, $phone, $email, $whatsapp, $map_link, $office_hours);
        }

        if($stmt->execute()){
            $message = "Contact settings updated successfully.";

            $refresh = $conn->query("SELECT * FROM contact_info ORDER BY id DESC LIMIT 1");
            if($refresh && $refresh->num_rows > 0){
                $contact = $refresh->fetch_assoc();
            }
        } else {
            $error = "Failed to save contact settings.";
        }
    }
}

/* DEFAULT VALUES */
$address_value = $contact['address'] ?? 'Kano State, Nigeria';
$phone_value = $contact['phone'] ?? '+234 903 174 0606';
$email_value = $contact['email'] ?? 'info@ammamrice.com';
$whatsapp_value = $contact['whatsapp'] ?? '2349031740606';
$map_link_value = $contact['map_link'] ?? '';
$office_hours_value = $contact['office_hours'] ?? 'Mon - Sat: 8:00 AM - 6:00 PM';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Settings | Ammam Admin</title>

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
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI',sans-serif;
}

body{
  background:linear-gradient(180deg,#faf8f3,#f4efe7);
  color:var(--text);
}

.admin-wrap{
  display:grid;
  grid-template-columns:270px 1fr;
  min-height:100vh;
}

.sidebar{
  background:linear-gradient(180deg,var(--dark),var(--brown));
  color:white;
  padding:30px 22px;
  position:sticky;
  top:0;
  height:100vh;
}

.sidebar h2{
  font-size:24px;
  margin-bottom:24px;
}

.sidebar a{
  display:block;
  color:#eee;
  text-decoration:none;
  padding:13px 14px;
  border-radius:12px;
  margin-bottom:8px;
  transition:.25s ease;
}

.sidebar a:hover,
.sidebar a.active{
  background:rgba(255,255,255,0.10);
  color:#fff;
}

.main{
  padding:36px;
}

.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:28px;
  gap:20px;
  flex-wrap:wrap;
}

.topbar h1{
  font-size:32px;
  color:var(--brown);
}

.topbar p{
  color:var(--muted);
  margin-top:6px;
}

.card{
  background:var(--card);
  border-radius:24px;
  box-shadow:var(--shadow);
  padding:30px;
  border:1px solid var(--border);
}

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

.form-grid{
  display:grid;
  grid-template-columns:1fr 360px;
  gap:28px;
  align-items:start;
}

.form-group{
  margin-bottom:22px;
}

label{
  display:block;
  font-weight:700;
  margin-bottom:10px;
  color:var(--brown);
}

input[type="text"],
input[type="email"],
textarea{
  width:100%;
  padding:14px 16px;
  border:1px solid var(--border);
  border-radius:14px;
  outline:none;
  font-size:15px;
  background:#fff;
  transition:.25s ease;
}

input[type="text"]:focus,
input[type="email"]:focus,
textarea:focus{
  border-color:var(--green);
  box-shadow:0 0 0 4px rgba(111,191,61,0.10);
}

textarea{
  min-height:120px;
  resize:vertical;
}

.actions{
  display:flex;
  gap:14px;
  flex-wrap:wrap;
  margin-top:10px;
}

.btn{
  border:none;
  padding:14px 22px;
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
  background:#f4eee4;
  color:var(--brown);
}

.btn-secondary:hover{
  background:#eadfcd;
}

.preview-card{
  background:linear-gradient(135deg,#fffdf9,#f8f4ec);
  border:1px solid var(--border);
  border-radius:20px;
  padding:22px;
}

.preview-card h3{
  color:var(--brown);
  margin-bottom:14px;
}

.preview-box{
  background:white;
  border:1px solid var(--border);
  border-radius:18px;
  padding:20px;
  line-height:1.9;
  color:#555;
}

.preview-box strong{
  color:var(--brown);
}

.helper{
  font-size:13px;
  color:var(--muted);
  line-height:1.7;
  margin-top:8px;
}

.map-note{
  margin-top:16px;
  padding:14px;
  border-radius:14px;
  background:#faf6ef;
  border:1px solid var(--border);
  color:#666;
  font-size:14px;
  line-height:1.8;
}

@media (max-width:980px){
  .admin-wrap{
    grid-template-columns:1fr;
  }

  .sidebar{
    position:relative;
    height:auto;
  }

  .form-grid{
    grid-template-columns:1fr;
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
    <a href="dashboard.php">Dashboard</a>
    <a href="site_settings.php">Site Settings</a>
    <a href="contact_settings.php" class="active">Contact Settings</a>
    <a href="add_hero.php">Add Hero Slide</a>
    <a href="view_hero.php">View Hero Slides</a>
    <a href="add_product.php">Add Product</a>
    <a href="view_products.php">View Products</a>
    <a href="add_gallery.php">Add Gallery</a>
    <a href="view_gallery.php">View Gallery</a>
    <a href="add_news.php">Add News</a>
    <a href="view_news.php">View News</a>
    <a href="logout.php">Logout</a>
  </aside>

  <main class="main">
    <div class="topbar">
      <div>
        <h1>Contact Settings</h1>
        <p>Manage your company address, phone, email, WhatsApp, map link, and office hours.</p>
      </div>
    </div>

    <div class="card">
      <?php if($message): ?>
        <div class="message success"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>

      <?php if($error): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-grid">
          <div>
            <div class="form-group">
              <label for="address">Company Address</label>
              <textarea id="address" name="address" required><?php echo htmlspecialchars($address_value); ?></textarea>
            </div>

            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone_value); ?>" required>
            </div>

            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email_value); ?>" required>
            </div>

            <div class="form-group">
              <label for="whatsapp">WhatsApp Number</label>
              <input type="text" id="whatsapp" name="whatsapp" value="<?php echo htmlspecialchars($whatsapp_value); ?>" placeholder="2349031740606">
              <p class="helper">Use international format without + or spaces.</p>
            </div>

            <div class="form-group">
              <label for="office_hours">Office Hours</label>
              <input type="text" id="office_hours" name="office_hours" value="<?php echo htmlspecialchars($office_hours_value); ?>" placeholder="Mon - Sat: 8:00 AM - 6:00 PM">
            </div>

            <div class="form-group">
              <label for="map_link">Google Map Embed Link</label>
              <textarea id="map_link" name="map_link" placeholder="Paste your Google Maps embed URL or iframe src link here"><?php echo htmlspecialchars($map_link_value); ?></textarea>
              <p class="helper">
                Paste only the Google Maps embed URL if possible.
              </p>
            </div>

            <div class="actions">
              <button type="submit" class="btn btn-primary">Save Contact Settings</button>
              <a href="../contact.php" target="_blank" class="btn btn-secondary">Preview Contact Page</a>
            </div>
          </div>

          <div>
            <div class="preview-card">
              <h3>Live Preview</h3>

              <div class="preview-box">
                <p><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($address_value)); ?></p>
                <p><strong>Phone:</strong><br><?php echo htmlspecialchars($phone_value); ?></p>
                <p><strong>Email:</strong><br><?php echo htmlspecialchars($email_value); ?></p>
                <p><strong>WhatsApp:</strong><br><?php echo htmlspecialchars($whatsapp_value); ?></p>
                <p><strong>Office Hours:</strong><br><?php echo htmlspecialchars($office_hours_value); ?></p>
              </div>

              <div class="map-note">
                <strong>Map Tip:</strong><br>
                Open Google Maps → search your company location → Share → Embed a map → copy the embed URL.
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </main>

</div>

</body>
</html>