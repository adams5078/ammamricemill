<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
:root{
  --admin-brown:#5a3e1b;
  --admin-deep:#2b1c0d;
  --admin-gold:#b07a2d;
  --admin-green:#6fbf3d;
  --admin-light-green:#8ed957;
  --admin-white:#ffffff;
  --admin-muted:#d7cfc4;
  --admin-border:rgba(255,255,255,0.08);
  --admin-shadow:0 20px 45px rgba(0,0,0,0.18);
}

/* SIDEBAR */
.admin-sidebar{
  width:280px;
  min-height:100vh;
  background:
    linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01)),
    linear-gradient(180deg, var(--admin-deep), #1b1208);
  color:var(--admin-white);
  position:fixed;
  top:0;
  left:0;
  z-index:1200;
  overflow:hidden;
  box-shadow:var(--admin-shadow);
  display:flex;
  flex-direction:column;
}

.admin-sidebar::before{
  content:"";
  position:absolute;
  top:-80px;
  right:-80px;
  width:220px;
  height:220px;
  background:radial-gradient(circle, rgba(176,122,45,0.25), transparent 65%);
  border-radius:50%;
  animation:sidebarGlow 8s ease-in-out infinite alternate;
}

.admin-sidebar::after{
  content:"";
  position:absolute;
  bottom:-90px;
  left:-90px;
  width:240px;
  height:240px;
  background:radial-gradient(circle, rgba(111,191,61,0.20), transparent 65%);
  border-radius:50%;
  animation:sidebarGlowTwo 10s ease-in-out infinite alternate;
}

@keyframes sidebarGlow{
  from{transform:translateY(0) scale(1);}
  to{transform:translateY(20px) scale(1.08);}
}

@keyframes sidebarGlowTwo{
  from{transform:translateX(0) scale(1);}
  to{transform:translateX(20px) scale(1.1);}
}

.sidebar-top{
  position:relative;
  z-index:2;
  padding:26px 22px 18px;
  border-bottom:1px solid var(--admin-border);
}

.sidebar-brand{
  display:flex;
  align-items:center;
  gap:14px;
}

.sidebar-logo{
  width:56px;
  height:56px;
  border-radius:16px;
  background:linear-gradient(135deg, var(--admin-brown), var(--admin-gold));
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:800;
  font-size:20px;
  color:#fff;
  box-shadow:0 10px 25px rgba(0,0,0,0.22);
  animation:logoFloat 3s ease-in-out infinite;
}

@keyframes logoFloat{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(-4px);}
}

.sidebar-brand-text h2{
  font-size:18px;
  line-height:1.2;
  margin-bottom:4px;
  color:#fff;
}

.sidebar-brand-text p{
  font-size:12px;
  color:var(--admin-muted);
  letter-spacing:.3px;
}

.sidebar-menu{
  position:relative;
  z-index:2;
  padding:18px 14px 24px;
  flex:1;
  overflow-y:auto;
}

.sidebar-section-title{
  font-size:11px;
  text-transform:uppercase;
  letter-spacing:1.2px;
  color:#b9aa96;
  padding:10px 12px 8px;
}

.sidebar-nav{
  display:flex;
  flex-direction:column;
  gap:8px;
}

.sidebar-link{
  display:flex;
  align-items:center;
  gap:12px;
  padding:14px 14px;
  border-radius:16px;
  text-decoration:none;
  color:#f3eee7;
  transition:.28s ease;
  position:relative;
  overflow:hidden;
  border:1px solid transparent;
}

.sidebar-link::before{
  content:"";
  position:absolute;
  inset:0;
  background:linear-gradient(90deg, rgba(255,255,255,0.08), transparent);
  transform:translateX(-100%);
  transition:.45s ease;
}

.sidebar-link:hover::before{
  transform:translateX(100%);
}

.sidebar-link:hover{
  background:rgba(255,255,255,0.06);
  border-color:rgba(255,255,255,0.08);
  transform:translateX(4px);
}

.sidebar-link.active{
  background:linear-gradient(90deg, rgba(111,191,61,0.20), rgba(142,217,87,0.10));
  border:1px solid rgba(142,217,87,0.25);
  color:#fff;
  box-shadow:0 10px 24px rgba(0,0,0,0.16);
}

.sidebar-link.active .sidebar-icon{
  background:linear-gradient(135deg, var(--admin-light-green), var(--admin-green));
  color:#fff;
}

.sidebar-icon{
  width:40px;
  height:40px;
  min-width:40px;
  border-radius:12px;
  background:rgba(255,255,255,0.08);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  transition:.28s ease;
}

.sidebar-link:hover .sidebar-icon{
  transform:scale(1.08);
  background:rgba(255,255,255,0.12);
}

.sidebar-text{
  display:flex;
  flex-direction:column;
}

.sidebar-text strong{
  font-size:14px;
  font-weight:700;
  line-height:1.2;
}

.sidebar-text span{
  font-size:11px;
  color:#cbbfad;
  margin-top:2px;
}

.sidebar-footer{
  position:relative;
  z-index:2;
  padding:16px 14px 20px;
  border-top:1px solid var(--admin-border);
}

.sidebar-footer-box{
  padding:14px;
  border-radius:18px;
  background:rgba(255,255,255,0.05);
  border:1px solid rgba(255,255,255,0.06);
  text-align:center;
}

.sidebar-footer-box h4{
  font-size:14px;
  margin-bottom:6px;
  color:#fff;
}

.sidebar-footer-box p{
  font-size:12px;
  color:#cdbfae;
  line-height:1.5;
}

/* PAGE LAYOUT SUPPORT */
.admin-main{
  margin-left:280px;
  min-height:100vh;
  background:#f7f4ee;
}

/* MOBILE */
.sidebar-toggle{
  display:none;
}

@media (max-width: 991px){
  .admin-sidebar{
    transform:translateX(-100%);
    transition:.35s ease;
  }

  .admin-sidebar.open{
    transform:translateX(0);
  }

  .admin-main{
    margin-left:0;
  }

  .sidebar-toggle{
    display:flex;
    position:fixed;
    top:16px;
    left:16px;
    z-index:1300;
    width:48px;
    height:48px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg, var(--admin-brown), var(--admin-gold));
    color:#fff;
    font-size:22px;
    align-items:center;
    justify-content:center;
    box-shadow:0 12px 24px rgba(0,0,0,0.18);
    cursor:pointer;
  }
}
</style>

<button class="sidebar-toggle" id="sidebarToggle">☰</button>

<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-top">
    <div class="sidebar-brand">
      <div class="sidebar-logo">AR</div>
      <div class="sidebar-brand-text">
        <h2>Ammam Rice</h2>
        <p>Admin Control Panel</p>
      </div>
    </div>
  </div>

  <div class="sidebar-menu">
    <div class="sidebar-section-title">Main</div>
    <nav class="sidebar-nav">
      <a href="dashboard.php" class="sidebar-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">🏠</div>
        <div class="sidebar-text">
          <strong>Dashboard</strong>
          <span>Overview & quick stats</span>
        </div>
      </a>

      <a href="site_settings.php" class="sidebar-link <?php echo $current_page == 'site_settings.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">⚙️</div>
        <div class="sidebar-text">
          <strong>Site Settings</strong>
          <span>Brand name, logo & footer</span>
        </div>
      </a>

      <a href="contact_settings.php" class="sidebar-link <?php echo $current_page == 'contact_settings.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">📞</div>
        <div class="sidebar-text">
          <strong>Contact Settings</strong>
          <span>Phone, email & address</span>
        </div>
      </a>
    </nav>

    <div class="sidebar-section-title">Homepage</div>
    <nav class="sidebar-nav">
      <a href="view_hero.php" class="sidebar-link <?php echo $current_page == 'view_hero.php' || $current_page == 'edit_hero.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">🎞️</div>
        <div class="sidebar-text">
          <strong>Hero Slides</strong>
          <span>Manage homepage sliders</span>
        </div>
      </a>
    </nav>

    <div class="sidebar-section-title">Content</div>
    <nav class="sidebar-nav">
      <a href="view_products.php" class="sidebar-link <?php echo $current_page == 'view_products.php' || $current_page == 'edit_product.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">🛍️</div>
        <div class="sidebar-text">
          <strong>Products</strong>
          <span>Add and edit products</span>
        </div>
      </a>

      <a href="view_gallery.php" class="sidebar-link <?php echo $current_page == 'view_gallery.php' || $current_page == 'edit_gallery.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">🖼️</div>
        <div class="sidebar-text">
          <strong>Gallery</strong>
          <span>Manage gallery images</span>
        </div>
      </a>

      <a href="view_news.php" class="sidebar-link <?php echo $current_page == 'view_news.php' || $current_page == 'edit_news.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">📰</div>
        <div class="sidebar-text">
          <strong>News</strong>
          <span>Publish company updates</span>
        </div>
      </a>

      <a href="team_members.php" class="sidebar-link <?php echo $current_page == 'team_members.php' ? 'active' : ''; ?>">
        <div class="sidebar-icon">👥</div>
        <div class="sidebar-text">
          <strong>Team Members</strong>
          <span>Leadership and staff</span>
        </div>
      </a>
    </nav>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-footer-box">
      <h4>Admin Panel</h4>
      <p>One shared sidebar across all admin pages for a clean and professional dashboard.</p>
    </div>
  </div>
</aside>

<script>
const sidebarToggle = document.getElementById('sidebarToggle');
const adminSidebar = document.getElementById('adminSidebar');

if(sidebarToggle && adminSidebar){
  sidebarToggle.addEventListener('click', function(){
    adminSidebar.classList.toggle('open');
  });
}
</script>