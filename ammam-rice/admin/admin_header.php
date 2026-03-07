<?php
if (!isset($page_title)) {
    $page_title = 'Admin Panel';
}
?>
<style>
.admin-topbar{
  margin-left:270px;
  min-height:78px;
  background:rgba(255,255,255,0.92);
  backdrop-filter:blur(10px);
  border-bottom:1px solid #eee3d4;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:16px 24px;
  position:sticky;
  top:0;
  z-index:900;
  box-shadow:0 8px 24px rgba(0,0,0,0.04);
}

.topbar-left h1{
  font-size:24px;
  color:#5a3e1b;
  margin:0 0 2px;
}

.topbar-left p{
  font-size:13px;
  color:#777;
  margin:0;
}

.topbar-right{
  display:flex;
  align-items:center;
  gap:14px;
  flex-wrap:wrap;
}

.topbar-badge{
  padding:10px 14px;
  border-radius:999px;
  background:linear-gradient(135deg,#8ed957,#6fbf3d);
  color:#fff;
  font-size:13px;
  font-weight:700;
  box-shadow:0 10px 20px rgba(111,191,61,0.18);
}

.admin-main-content{
  margin-left:270px;
  padding:24px;
  min-height:calc(100vh - 78px);
  background:#f7f4ee;
}

.admin-card{
  background:#fff;
  border:1px solid #ede3d4;
  border-radius:22px;
  box-shadow:0 12px 30px rgba(0,0,0,0.06);
  padding:22px;
}

.admin-grid{
  display:grid;
  gap:20px;
}

.stats-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:18px;
  margin-bottom:24px;
}

.stat-box{
  background:linear-gradient(135deg,#fff,#fcf8f1);
  border:1px solid #eee2d1;
  border-radius:22px;
  padding:22px;
  box-shadow:0 10px 24px rgba(0,0,0,0.05);
  transition:.28s ease;
}

.stat-box:hover{
  transform:translateY(-4px);
}

.stat-box h3{
  margin:0 0 10px;
  color:#777;
  font-size:14px;
}

.stat-box .value{
  font-size:32px;
  font-weight:800;
  color:#5a3e1b;
}

.quick-actions{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:14px;
}

.quick-btn{
  text-decoration:none;
  background:linear-gradient(135deg,#6fbf3d,#8ed957);
  color:#fff;
  padding:14px 16px;
  border-radius:16px;
  text-align:center;
  font-weight:700;
  box-shadow:0 10px 22px rgba(111,191,61,0.18);
  transition:.28s ease;
}

.quick-btn:hover{
  transform:translateY(-3px);
}

.admin-table-wrap{
  overflow-x:auto;
}

.admin-table{
  width:100%;
  border-collapse:collapse;
}

.admin-table th,
.admin-table td{
  padding:14px 12px;
  border-bottom:1px solid #eee7dc;
  text-align:left;
  vertical-align:middle;
}

.admin-table th{
  color:#5a3e1b;
  background:#faf7f2;
}

.admin-btn{
  display:inline-block;
  border:none;
  text-decoration:none;
  cursor:pointer;
  padding:10px 14px;
  border-radius:12px;
  font-weight:700;
  transition:.25s ease;
}

.admin-btn-primary{
  background:linear-gradient(135deg,#6fbf3d,#8ed957);
  color:#fff;
}

.admin-btn-warning{
  background:linear-gradient(135deg,#f0ad4e,#d98b12);
  color:#fff;
}

.admin-btn-danger{
  background:linear-gradient(135deg,#d9534f,#c9302c);
  color:#fff;
}

.admin-btn-secondary{
  background:#f5efe5;
  color:#5a3e1b;
}

.admin-btn:hover{
  transform:translateY(-2px);
}

.admin-form-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:18px;
}

.admin-form-group{
  display:flex;
  flex-direction:column;
  gap:8px;
}

.admin-form-group.full{
  grid-column:1 / -1;
}

.admin-form-group label{
  font-weight:700;
  color:#5a3e1b;
}

.admin-form-group input,
.admin-form-group textarea,
.admin-form-group select{
  width:100%;
  padding:14px 14px;
  border:1px solid #e6d9c6;
  border-radius:14px;
  outline:none;
  font:inherit;
  background:#fff;
  transition:.2s ease;
}

.admin-form-group textarea{
  min-height:140px;
  resize:vertical;
}

.admin-form-group input:focus,
.admin-form-group textarea:focus,
.admin-form-group select:focus{
  border-color:#8ed957;
  box-shadow:0 0 0 4px rgba(142,217,87,0.12);
}

.page-actions{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
  margin-bottom:18px;
}

.thumb{
  width:70px;
  height:70px;
  border-radius:12px;
  object-fit:cover;
  border:1px solid #eadfcd;
}

.alert{
  padding:14px 16px;
  border-radius:14px;
  margin-bottom:18px;
  font-weight:600;
}

.alert-success{
  background:#edf8e8;
  color:#2f6b1f;
  border:1px solid #cfe7c4;
}

.alert-error{
  background:#fff0f0;
  color:#b52f2f;
  border:1px solid #efc7c7;
}

@media (max-width:991px){
  .admin-topbar,
  .admin-main-content{
    margin-left:0;
  }

  .admin-topbar{
    padding:16px;
    min-height:auto;
    flex-direction:column;
    align-items:flex-start;
    gap:12px;
  }
}
</style>

<div class="admin-topbar">
  <div class="topbar-left">
    <h1><?php echo htmlspecialchars($page_title); ?></h1>
    <p>Welcome to your Ammam Rice administration panel</p>
  </div>

  <div class="topbar-right">
    <div class="topbar-badge">Admin Panel</div>
  </div>
</div>