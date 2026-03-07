<?php
session_start();
include '../includes/db.php';

/* OPTIONAL LOGIN CHECK
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}
*/

/* ENSURE logo COLUMN EXISTS */
$checkColumn = $conn->query("SHOW COLUMNS FROM site_settings LIKE 'logo'");
if($checkColumn && $checkColumn->num_rows == 0){
    $conn->query("ALTER TABLE site_settings ADD COLUMN logo VARCHAR(255) NULL AFTER footer_text");
}

$message = '';
$error = '';

/* CREATE upload folder if not exists */
$uploadDir = "../uploads/settings/";
if(!is_dir($uploadDir)){
    mkdir($uploadDir, 0777, true);
}

/* GET CURRENT SETTINGS */
$settings = null;
$result = $conn->query("SELECT * FROM site_settings ORDER BY id DESC LIMIT 1");
if($result && $result->num_rows > 0){
    $settings = $result->fetch_assoc();
}

/* HANDLE SAVE */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $site_name = trim($_POST['site_name'] ?? '');
    $footer_text = trim($_POST['footer_text'] ?? '');
    $current_logo = trim($_POST['current_logo'] ?? '');
    $logoPath = $current_logo;

    if($site_name === ''){
        $error = "Site name is required.";
    } else {

        if(isset($_FILES['logo']) && !empty($_FILES['logo']['name'])){
            $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $_FILES['logo']['name']);
            $targetPath = $uploadDir . $fileName;

            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if(!in_array($ext, $allowed)){
                $error = "Only JPG, JPEG, PNG, and WEBP logo files are allowed.";
            } else {
                if(move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)){
                    $logoPath = 'uploads/settings/' . $fileName;
                } else {
                    $error = "Logo upload failed.";
                }
            }
        }

        if($error === ''){
            if($settings){
                $stmt = $conn->prepare("UPDATE site_settings SET site_name=?, footer_text=?, logo=? WHERE id=?");
                $stmt->bind_param("sssi", $site_name, $footer_text, $logoPath, $settings['id']);
            } else {
                $stmt = $conn->prepare("INSERT INTO site_settings (site_name, footer_text, logo) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $site_name, $footer_text, $logoPath);
            }

            if($stmt->execute()){
                $message = "Site settings updated successfully.";

                $refresh = $conn->query("SELECT * FROM site_settings ORDER BY id DESC LIMIT 1");
                if($refresh && $refresh->num_rows > 0){
                    $settings = $refresh->fetch_assoc();
                }
            } else {
                $error = "Failed to save settings.";
            }
        }
    }
}

/* DEFAULT VALUES */
$site_name_value = $settings['site_name'] ?? 'AMMAM RICE MILL LIMITED';
$footer_text_value = $settings['footer_text'] ?? '© 2026 Ammam Rice. All Rights Reserved';
$logo_value = $settings['logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Site Settings | Ammam Admin</title>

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
  grid-template-columns:1fr 320px;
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
textarea,
input[type="file"]{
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
textarea:focus{
  border-color:var(--green);
  box-shadow:0 0 0 4px rgba(111,191,61,0.10);
}

textarea{
  min-height:130px;
  resize:vertical;
}

.logo-card{
  background:linear-gradient(180deg,#fffdf9,#f8f4ec);
  border:1px solid var(--border);
  border-radius:20px;
  padding:22px;
}

.logo-preview-wrap{
  width:100%;
  aspect-ratio:1/1;
  border-radius:18px;
  border:2px dashed #d8cfbf;
  background:white;
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  margin-bottom:16px;
}

.logo-preview-wrap img{
  width:100%;
  height:100%;
  object-fit:contain;
}

.logo-placeholder{
  text-align:center;
  color:#999;
  padding:20px;
}

.logo-placeholder strong{
  display:block;
  color:var(--brown);
  font-size:20px;
  margin-bottom:6px;
}

.helper{
  font-size:13px;
  color:var(--muted);
  line-height:1.7;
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

.preview-panel{
  margin-top:28px;
  padding:22px;
  border-radius:20px;
  background:linear-gradient(135deg,#24180b,#5a3e1b);
  color:white;
  overflow:hidden;
  position:relative;
}

.preview-panel::before{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at top right, rgba(255,255,255,.10), transparent 30%),
    radial-gradient(circle at bottom left, rgba(142,217,87,.18), transparent 25%);
}

.preview-inner{
  position:relative;
  z-index:2;
}

.preview-brand{
  display:flex;
  align-items:center;
  gap:14px;
  margin-bottom:16px;
}

.preview-brand-logo{
  width:58px;
  height:58px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--brown),var(--gold));
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  color:white;
  font-weight:800;
}

.preview-brand-logo img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.preview-brand h3{
  font-size:22px;
}

.preview-footer{
  margin-top:22px;
  color:#f1eadf;
  font-size:14px;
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
    <a href="site_settings.php" class="active">Site Settings</a>
    <a href="contact_settings.php">Contact Settings</a>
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
        <h1>Site Settings</h1>
        <p>Update your company name, footer text, and brand logo.</p>
      </div>
    </div>

    <div class="card">
      <?php if($message): ?>
        <div class="message success"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>

      <?php if($error): ?>
        <div class="message error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="current_logo" value="<?php echo htmlspecialchars($logo_value); ?>">

        <div class="form-grid">
          <div>
            <div class="form-group">
              <label for="site_name">Site Name</label>
              <input type="text" id="site_name" name="site_name" value="<?php echo htmlspecialchars($site_name_value); ?>" required>
            </div>

            <div class="form-group">
              <label for="footer_text">Footer Text</label>
              <textarea id="footer_text" name="footer_text" placeholder="Enter footer copyright text"><?php echo htmlspecialchars($footer_text_value); ?></textarea>
            </div>

            <div class="actions">
              <button type="submit" class="btn btn-primary">Save Settings</button>
              <a href="../index.php" target="_blank" class="btn btn-secondary">Preview Website</a>
            </div>
          </div>

          <div>
            <div class="logo-card">
              <label for="logo">Company Logo</label>

              <div class="logo-preview-wrap" id="logoPreviewWrap">
                <?php if(!empty($logo_value)): ?>
                  <img src="../<?php echo htmlspecialchars($logo_value); ?>" alt="Current Logo" id="logoPreview">
                <?php else: ?>
                  <div class="logo-placeholder" id="logoPlaceholder">
                    <strong>No Logo Yet</strong>
                    Upload your company logo here
                  </div>
                  <img src="" alt="Logo Preview" id="logoPreview" style="display:none;">
                <?php endif; ?>
              </div>

              <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp">

              <p class="helper" style="margin-top:12px;">
                Recommended: square logo, PNG or WEBP, transparent background if possible.
              </p>
            </div>

            <div class="preview-panel">
              <div class="preview-inner">
                <div class="preview-brand">
                  <div class="preview-brand-logo" id="miniLogoBox">
                    <?php if(!empty($logo_value)): ?>
                      <img src="../<?php echo htmlspecialchars($logo_value); ?>" alt="Logo" id="miniLogoImg">
                    <?php else: ?>
                      <span id="miniLogoText">AR</span>
                      <img src="" alt="Logo" id="miniLogoImg" style="display:none;">
                    <?php endif; ?>
                  </div>
                  <div>
                    <h3 id="previewSiteName"><?php echo htmlspecialchars($site_name_value); ?></h3>
                    <small>Premium Rice Company</small>
                  </div>
                </div>

                <div class="preview-footer" id="previewFooterText">
                  <?php echo htmlspecialchars($footer_text_value); ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </main>

</div>

<script>
const siteNameInput = document.getElementById('site_name');
const footerTextInput = document.getElementById('footer_text');
const previewSiteName = document.getElementById('previewSiteName');
const previewFooterText = document.getElementById('previewFooterText');

if(siteNameInput){
  siteNameInput.addEventListener('input', function(){
    previewSiteName.textContent = this.value.trim() || 'AMMAM RICE MILL LIMITED';
  });
}

if(footerTextInput){
  footerTextInput.addEventListener('input', function(){
    previewFooterText.textContent = this.value.trim() || '© 2026 Ammam Rice. All Rights Reserved';
  });
}

const logoInput = document.getElementById('logo');
const logoPreview = document.getElementById('logoPreview');
const logoPlaceholder = document.getElementById('logoPlaceholder');
const miniLogoImg = document.getElementById('miniLogoImg');
const miniLogoText = document.getElementById('miniLogoText');

if(logoInput){
  logoInput.addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;

    const reader = new FileReader();
    reader.onload = function(event){
      if(logoPreview){
        logoPreview.src = event.target.result;
        logoPreview.style.display = 'block';
      }
      if(logoPlaceholder){
        logoPlaceholder.style.display = 'none';
      }
      if(miniLogoImg){
        miniLogoImg.src = event.target.result;
        miniLogoImg.style.display = 'block';
      }
      if(miniLogoText){
        miniLogoText.style.display = 'none';
      }
    };
    reader.readAsDataURL(file);
  });
}
</script>

</body>
</html>