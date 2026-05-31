<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();

$db = getDB();
// Pending bookings count
$pendingCount = 0;
$pendingReviews = 0;
$todayRevenue = 0;
if ($db) {
    $r = $db->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed' AND booking_date=CURDATE()");
    $pendingCount = $r ? $r->fetch_row()[0] : 0;
    $r2 = $db->query("SELECT COUNT(*) FROM reviews WHERE approved=0");
    $pendingReviews = $r2 ? $r2->fetch_row()[0] : 0;
    $r3 = $db->query("SELECT COALESCE(SUM(total),0) FROM bills WHERE bill_date=CURDATE() AND payment_status='paid'");
    $todayRevenue = $r3 ? $r3->fetch_row()[0] : 0;
}
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $pageTitle ?? 'Admin' ?> | STS Admin</title>
<link rel="icon" href="../assets/images/favicon.ico">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="admin-sidebar-header">
    <img src="../assets/images/logo-clean.png" alt="STS Logo">
    <div>
      <div class="name"><?= htmlspecialchars($_SESSION['admin_name']) ?></div>
      <div class="role"><?= strtoupper($_SESSION['admin_role']) ?></div>
    </div>
  </div>
  <nav class="admin-nav">
    <div class="admin-nav-section">Main</div>
    <a href="dashboard.php" class="admin-nav-link <?= $currentPage==='dashboard'?'active':'' ?>">
      <i class="fas fa-tachometer-alt"></i>Dashboard
      <?php if ($pendingCount > 0): ?>
      <span class="admin-badge"><?= $pendingCount ?></span>
      <?php endif; ?>
    </a>
    <div class="admin-nav-section">Bookings</div>
    <a href="bookings.php" class="admin-nav-link <?= $currentPage==='bookings'?'active':'' ?>">
      <i class="fas fa-calendar-check"></i>All Bookings
    </a>
    <a href="bookings.php?filter=today" class="admin-nav-link">
      <i class="fas fa-calendar-day"></i>Today's Schedule
    </a>
    <div class="admin-nav-section">Billing</div>
    <a href="billing.php" class="admin-nav-link <?= $currentPage==='billing'?'active':'' ?>">
      <i class="fas fa-file-invoice-dollar"></i>Create Bill
    </a>
    <a href="bills.php" class="admin-nav-link <?= $currentPage==='bills'?'active':'' ?>">
      <i class="fas fa-receipt"></i>All Bills
    </a>
    <div class="admin-nav-section">Reports</div>
    <a href="reports.php" class="admin-nav-link <?= $currentPage==='reports'?'active':'' ?>">
      <i class="fas fa-chart-bar"></i>Transaction Reports
    </a>
    <div class="admin-nav-section">Management</div>
    <a href="employees.php" class="admin-nav-link <?= $currentPage==='employees'?'active':'' ?>">
      <i class="fas fa-users"></i>Employees
    </a>
    <a href="services.php" class="admin-nav-link <?= $currentPage==='services'?'active':'' ?>">
      <i class="fas fa-spa"></i>Services & Prices
    </a>
    <a href="reviews.php" class="admin-nav-link <?= $currentPage==='reviews'?'active':'' ?>">
      <i class="fas fa-star"></i>Reviews
      <?php if ($pendingReviews > 0): ?>
      <span class="admin-badge"><?= $pendingReviews ?></span>
      <?php endif; ?>
    </a>
    <div class="admin-nav-section">System</div>
    <a href="change_password.php" class="admin-nav-link <?= $currentPage==='change_password'?'active':'' ?>">
      <i class="fas fa-key"></i>Change Password
    </a>
    <a href="logout.php" class="admin-nav-link" style="color:#e74c3c;">
      <i class="fas fa-sign-out-alt"></i>Logout
    </a>
  </nav>
</aside>

<!-- Main Wrapper -->
<div class="admin-main">
  <div class="admin-topbar">
    <div style="display:flex;align-items:center;gap:16px;">
      <button onclick="document.getElementById('adminSidebar').classList.toggle('open')" style="background:none;border:none;color:var(--gold);font-size:1.3rem;cursor:pointer;display:none;" id="sidebarToggle">
        <i class="fas fa-bars"></i>
      </button>
      <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
    </div>
    <div class="admin-topbar-actions">
      <div style="font-size:.78rem;color:var(--text-muted);">
        <i class="fas fa-rupee-sign" style="color:var(--gold);"></i>
        Today's Revenue: <strong style="color:var(--gold);">₹<?= number_format($todayRevenue) ?></strong>
      </div>
      <a href="../index.php" target="_blank" class="btn btn-outline" style="padding:7px 14px;font-size:.72rem;">
        <i class="fas fa-external-link-alt"></i>View Site
      </a>
      <a href="logout.php" class="btn btn-dark" style="padding:7px 14px;font-size:.72rem;">
        <i class="fas fa-sign-out-alt"></i>Logout
      </a>
    </div>
  </div>
  <div class="admin-content">
