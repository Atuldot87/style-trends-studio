<?php
$pageTitle = 'Dashboard';
require_once '_header.php';

// Stats
$todayBookings  = $db->query("SELECT COUNT(*) FROM bookings WHERE booking_date=CURDATE()")->fetch_row()[0];
$totalBookings  = $db->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
$monthRevenue   = $db->query("SELECT COALESCE(SUM(total),0) FROM bills WHERE MONTH(bill_date)=MONTH(NOW()) AND YEAR(bill_date)=YEAR(NOW()) AND payment_status='paid'")->fetch_row()[0];
$totalRevenue   = $db->query("SELECT COALESCE(SUM(total),0) FROM bills WHERE payment_status='paid'")->fetch_row()[0];
$pendingBookings= $db->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed' AND booking_date>=CURDATE()")->fetch_row()[0];
$totalCustomers = $db->query("SELECT COUNT(DISTINCT customer_phone) FROM bookings")->fetch_row()[0];
$pendingReviewsCount = $db->query("SELECT COUNT(*) FROM reviews WHERE approved=0")->fetch_row()[0];
$todayBills     = $db->query("SELECT COUNT(*) FROM bills WHERE bill_date=CURDATE()")->fetch_row()[0];

// Today's bookings detail
$todayList = $db->query("SELECT * FROM bookings WHERE booking_date=CURDATE() ORDER BY time_slot ASC");

// Recent bookings
$recentBookings = $db->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 10");

// Top services this month
$topServices = $db->query("SELECT service_name, COUNT(*) as cnt FROM bookings WHERE MONTH(booking_date)=MONTH(NOW()) AND service_name!='' GROUP BY service_name ORDER BY cnt DESC LIMIT 5");
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
    <div class="stat-num"><?= $todayBookings ?></div>
    <div class="stat-label">Today's Bookings</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
    <div class="stat-num">₹<?= number_format($todayRevenue) ?></div>
    <div class="stat-label">Today's Revenue</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
    <div class="stat-num"><?= $pendingBookings ?></div>
    <div class="stat-label">Upcoming Bookings</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
    <div class="stat-num">₹<?= number_format($monthRevenue) ?></div>
    <div class="stat-label">This Month's Revenue</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-users"></i></div>
    <div class="stat-num"><?= number_format($totalCustomers) ?></div>
    <div class="stat-label">Total Customers</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-receipt"></i></div>
    <div class="stat-num"><?= $todayBills ?></div>
    <div class="stat-label">Today's Bills</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-star"></i></div>
    <div class="stat-num"><?= $pendingReviewsCount ?></div>
    <div class="stat-label">Pending Reviews</div>
    <?php if ($pendingReviewsCount > 0): ?>
    <a href="reviews.php" class="btn btn-outline btn-sm" style="margin-top:10px;">Approve</a>
    <?php endif; ?>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-wallet"></i></div>
    <div class="stat-num">₹<?= number_format($totalRevenue) ?></div>
    <div class="stat-label">Total Revenue</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px;">
  <!-- Today's Schedule -->
  <div class="admin-table-wrap">
    <div class="admin-table-header">
      <h3><i class="fas fa-calendar-day" style="color:var(--gold);margin-right:8px;"></i>Today's Schedule</h3>
      <a href="bookings.php?filter=today" class="btn btn-outline btn-sm">View All</a>
    </div>
    <table class="admin-table">
      <thead><tr><th>Time</th><th>Client</th><th>Service</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if ($todayList && $todayList->num_rows > 0): ?>
          <?php while ($b = $todayList->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--gold);font-weight:600;"><?= $b['time_slot'] ?></td>
            <td>
              <div style="font-weight:600;color:var(--white);"><?= htmlspecialchars($b['customer_name']) ?></div>
              <div style="font-size:.75rem;color:var(--text-muted);"><?= $b['customer_phone'] ?></div>
            </td>
            <td style="font-size:.82rem;"><?= htmlspecialchars($b['service_name'] ?: '—') ?></td>
            <td><span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
            <td>
              <a href="billing.php?booking_id=<?= $b['id'] ?>" class="btn btn-gold btn-sm">Bill</a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:30px;">No bookings today.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Top Services -->
  <div class="admin-table-wrap">
    <div class="admin-table-header">
      <h3><i class="fas fa-chart-pie" style="color:var(--gold);margin-right:8px;"></i>Top Services This Month</h3>
    </div>
    <table class="admin-table">
      <thead><tr><th>Service</th><th>Bookings</th></tr></thead>
      <tbody>
        <?php if ($topServices && $topServices->num_rows > 0): ?>
          <?php while ($s = $topServices->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($s['service_name']) ?></td>
            <td><span class="status-badge status-confirmed"><?= $s['cnt'] ?> bookings</span></td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="2" style="text-align:center;color:var(--text-muted);">No data yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Recent Bookings -->
<div class="admin-table-wrap">
  <div class="admin-table-header">
    <h3><i class="fas fa-clock" style="color:var(--gold);margin-right:8px;"></i>Recent Bookings</h3>
    <a href="bookings.php" class="btn btn-outline btn-sm">View All</a>
  </div>
  <div style="overflow-x:auto;">
  <table class="admin-table">
    <thead><tr><th>Ref</th><th>Client</th><th>Service</th><th>Date</th><th>Slot</th><th>Status</th><th>Payment</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while ($b = $recentBookings->fetch_assoc()): ?>
      <tr>
        <td style="color:var(--gold);font-weight:600;font-size:.78rem;"><?= $b['booking_ref'] ?></td>
        <td>
          <div style="font-weight:600;"><?= htmlspecialchars($b['customer_name']) ?></div>
          <div style="font-size:.72rem;color:var(--text-muted);"><?= $b['customer_phone'] ?></div>
        </td>
        <td style="font-size:.82rem;max-width:160px;"><?= htmlspecialchars($b['service_name'] ?: '—') ?></td>
        <td><?= date('d M Y', strtotime($b['booking_date'])) ?></td>
        <td><?= $b['time_slot'] ?></td>
        <td><span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
        <td><span class="status-badge status-<?= $b['payment_status'] ?>"><?= ucfirst(str_replace('_',' ',$b['payment_mode'])) ?></span></td>
        <td>
          <div class="action-btns">
            <a href="billing.php?booking_id=<?= $b['id'] ?>" class="btn btn-gold btn-sm"><i class="fas fa-receipt"></i></a>
            <a href="bookings.php?view=<?= $b['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
          </div>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  </div>
</div>

<?php require_once '_footer.php'; ?>
