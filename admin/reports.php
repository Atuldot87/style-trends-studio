<?php
$pageTitle = 'Transaction Reports';
require_once '_header.php';

// Date filters
$period  = $_GET['period'] ?? 'today';
$dateF   = $_GET['date_from'] ?? '';
$dateT   = $_GET['date_to'] ?? '';

switch ($period) {
    case 'today':     $dateF = $dateT = date('Y-m-d'); break;
    case 'yesterday': $dateF = $dateT = date('Y-m-d', strtotime('-1 day')); break;
    case 'week':      $dateF = date('Y-m-d', strtotime('monday this week')); $dateT = date('Y-m-d'); break;
    case 'month':     $dateF = date('Y-m-01'); $dateT = date('Y-m-d'); break;
    case 'lastmonth': $dateF = date('Y-m-01', strtotime('first day of last month')); $dateT = date('Y-m-t', strtotime('last day of last month')); break;
    case 'year':      $dateF = date('Y-01-01'); $dateT = date('Y-m-d'); break;
    case 'custom':    break; // use POST/GET values
}

$where = "bill_date BETWEEN '$dateF' AND '$dateT'";

// Summary stats
$summary = $db->query("SELECT
  COUNT(*) as total_bills,
  COALESCE(SUM(total),0) as total_revenue,
  COALESCE(SUM(subtotal),0) as total_subtotal,
  COALESCE(SUM(discount),0) as total_discount,
  COALESCE(SUM(gst),0) as total_gst,
  COALESCE(AVG(total),0) as avg_bill
FROM bills WHERE $where AND payment_status='paid'")->fetch_assoc();

// Payment mode breakdown
$payBreak = $db->query("SELECT payment_mode, COUNT(*) as cnt, SUM(total) as amt FROM bills WHERE $where GROUP BY payment_mode ORDER BY amt DESC");

// Daily summary (for range view)
$dailySummary = $db->query("SELECT bill_date, COUNT(*) as cnt, SUM(total) as revenue FROM bills WHERE $where GROUP BY bill_date ORDER BY bill_date DESC");

// Top services
$topSvcs = $db->query("SELECT bi.service_name, COUNT(*) as cnt, SUM(bi.total_price) as revenue FROM bill_items bi JOIN bills b ON bi.bill_id=b.id WHERE b.$where GROUP BY bi.service_name ORDER BY revenue DESC LIMIT 10");

// Top employees
$topEmps = $db->query("SELECT employee_name, employee_code, COUNT(*) as cnt, SUM(total) as revenue FROM bills WHERE $where AND employee_name!='' GROUP BY employee_name,employee_code ORDER BY revenue DESC LIMIT 10");

// Booking stats for period
$bookingStats = $db->query("SELECT status, COUNT(*) as cnt FROM bookings WHERE booking_date BETWEEN '$dateF' AND '$dateT' GROUP BY status");
$bStats = [];
while ($r = $bookingStats->fetch_assoc()) $bStats[$r['status']] = $r['cnt'];
?>

<!-- Period Selector -->
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;" class="no-print">
  <?php
  $periods = ['today'=>'Today','yesterday'=>'Yesterday','week'=>'This Week','month'=>'This Month','lastmonth'=>'Last Month','year'=>'This Year','custom'=>'Custom Range'];
  foreach ($periods as $k => $v):
  ?>
  <a href="reports.php?period=<?= $k ?>" class="btn btn-<?= $period===$k?'gold':'dark' ?> btn-sm"><?= $v ?></a>
  <?php endforeach; ?>
</div>

<?php if ($period === 'custom'): ?>
<div class="form-section no-print" style="padding:16px 20px;margin-bottom:24px;">
  <form method="GET" class="date-range-filter">
    <input type="hidden" name="period" value="custom">
    <label style="color:var(--gold);font-size:.72rem;letter-spacing:1px;">From:</label>
    <input type="date" name="date_from" value="<?= $dateF ?>">
    <label style="color:var(--gold);font-size:.72rem;letter-spacing:1px;">To:</label>
    <input type="date" name="date_to" value="<?= $dateT ?>">
    <button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-search"></i> Generate</button>
  </form>
</div>
<?php endif; ?>

<div style="text-align:center;margin-bottom:24px;" class="no-print">
  <p style="font-size:.9rem;color:var(--text-muted);">
    <i class="fas fa-calendar-alt" style="color:var(--gold);"></i>
    Report Period: <strong style="color:var(--white);"><?= date('d M Y', strtotime($dateF)) ?></strong>
    <?= $dateF !== $dateT ? ' — <strong style="color:var(--white);">'.date('d M Y', strtotime($dateT)).'</strong>' : '' ?>
  </p>
  <button onclick="window.print()" class="btn btn-outline btn-sm" style="margin-top:8px;"><i class="fas fa-print"></i> Print Report</button>
</div>

<!-- Summary Cards -->
<div class="stats-grid" style="margin-bottom:28px;">
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
    <div class="stat-num">₹<?= number_format($summary['total_revenue'],0) ?></div>
    <div class="stat-label">Total Revenue</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-receipt"></i></div>
    <div class="stat-num"><?= $summary['total_bills'] ?></div>
    <div class="stat-label">Total Bills</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
    <div class="stat-num">₹<?= number_format($summary['avg_bill'],0) ?></div>
    <div class="stat-label">Average Bill Value</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-tag"></i></div>
    <div class="stat-num">₹<?= number_format($summary['total_discount'],0) ?></div>
    <div class="stat-label">Total Discounts Given</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
    <div class="stat-num"><?= array_sum($bStats) ?></div>
    <div class="stat-label">Total Appointments</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
    <div class="stat-num"><?= $bStats['cancelled'] ?? 0 ?></div>
    <div class="stat-label">Cancellations</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px;">
  <!-- Payment Breakdown -->
  <div class="admin-table-wrap">
    <div class="admin-table-header"><h3><i class="fas fa-credit-card" style="color:var(--gold);margin-right:8px;"></i>Payment Mode Breakdown</h3></div>
    <table class="admin-table">
      <thead><tr><th>Payment Mode</th><th>Transactions</th><th>Amount</th></tr></thead>
      <tbody>
        <?php if ($payBreak): while ($p = $payBreak->fetch_assoc()): ?>
        <tr>
          <td><?= ucfirst(str_replace('_',' ',$p['payment_mode'])) ?></td>
          <td><?= $p['cnt'] ?></td>
          <td style="color:var(--gold);font-weight:600;">₹<?= number_format($p['amt'],2) ?></td>
        </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Top Employees -->
  <div class="admin-table-wrap">
    <div class="admin-table-header"><h3><i class="fas fa-user-tie" style="color:var(--gold);margin-right:8px;"></i>Top Performing Staff</h3></div>
    <table class="admin-table">
      <thead><tr><th>Employee</th><th>Code</th><th>Bills</th><th>Revenue</th></tr></thead>
      <tbody>
        <?php if ($topEmps): while ($e = $topEmps->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:600;"><?= htmlspecialchars($e['employee_name']) ?></td>
          <td style="color:var(--gold);"><?= htmlspecialchars($e['employee_code'] ?: '—') ?></td>
          <td><?= $e['cnt'] ?></td>
          <td style="color:var(--gold);font-weight:600;">₹<?= number_format($e['revenue'],0) ?></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted);">No data.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Top Services -->
<div class="admin-table-wrap" style="margin-bottom:28px;">
  <div class="admin-table-header"><h3><i class="fas fa-spa" style="color:var(--gold);margin-right:8px;"></i>Top Services by Revenue</h3></div>
  <table class="admin-table">
    <thead><tr><th>#</th><th>Service Name</th><th>Times Availed</th><th>Revenue Generated</th></tr></thead>
    <tbody>
      <?php if ($topSvcs): $rank=1; while ($s = $topSvcs->fetch_assoc()): ?>
      <tr>
        <td style="color:var(--gold);font-weight:700;">#<?= $rank++ ?></td>
        <td style="font-weight:600;"><?= htmlspecialchars($s['service_name']) ?></td>
        <td><?= $s['cnt'] ?> times</td>
        <td style="color:var(--gold);font-weight:600;">₹<?= number_format($s['revenue'],0) ?></td>
      </tr>
      <?php endwhile; else: ?>
      <tr><td colspan="4" style="text-align:center;color:var(--text-muted);">No data.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Daily Summary Table -->
<div class="admin-table-wrap">
  <div class="admin-table-header"><h3><i class="fas fa-calendar-alt" style="color:var(--gold);margin-right:8px;"></i>Day-wise Revenue Summary</h3></div>
  <table class="admin-table">
    <thead><tr><th>Date</th><th>Day</th><th>Bills Count</th><th>Revenue</th></tr></thead>
    <tbody>
      <?php if ($dailySummary && $dailySummary->num_rows > 0): ?>
        <?php while ($d = $dailySummary->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:600;"><?= date('d M Y', strtotime($d['bill_date'])) ?></td>
          <td style="color:var(--text-muted);"><?= date('l', strtotime($d['bill_date'])) ?></td>
          <td><?= $d['cnt'] ?></td>
          <td style="color:var(--gold);font-weight:700;">₹<?= number_format($d['revenue'],2) ?></td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:30px;">No transactions found for this period.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once '_footer.php'; ?>
