<?php
$pageTitle = 'Bookings';
require_once '_header.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $bId = (int)$_POST['booking_id'];
    $action = $_POST['action'];
    if ($action === 'confirm') {
        $db->query("UPDATE bookings SET status='confirmed' WHERE id=$bId");
    } elseif ($action === 'complete') {
        $db->query("UPDATE bookings SET status='completed' WHERE id=$bId");
    } elseif ($action === 'cancel') {
        $reason = $db->real_escape_string($_POST['cancel_reason'] ?? 'Cancelled by admin');
        $db->query("UPDATE bookings SET status='cancelled',cancel_reason='$reason' WHERE id=$bId");
    }
    header('Location: bookings.php'); exit;
}

// Filters
$filter  = $_GET['filter'] ?? '';
$search  = $db->real_escape_string($_GET['search'] ?? '');
$status  = $db->real_escape_string($_GET['status'] ?? '');
$dateF   = $db->real_escape_string($_GET['date_from'] ?? '');
$dateT   = $db->real_escape_string($_GET['date_to'] ?? '');

$where = '1=1';
if ($filter === 'today') $where .= " AND booking_date=CURDATE()";
if ($filter === 'upcoming') $where .= " AND booking_date>=CURDATE() AND status='confirmed'";
if ($search) $where .= " AND (customer_name LIKE '%$search%' OR customer_phone LIKE '%$search%' OR booking_ref LIKE '%$search%')";
if ($status) $where .= " AND status='$status'";
if ($dateF) $where .= " AND booking_date>='$dateF'";
if ($dateT) $where .= " AND booking_date<='$dateT'";

// View single booking
$viewBooking = null;
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $vr = $db->query("SELECT * FROM bookings WHERE id=$vid");
    $viewBooking = $vr ? $vr->fetch_assoc() : null;
}

$bookings = $db->query("SELECT * FROM bookings WHERE $where ORDER BY booking_date DESC, time_slot ASC");
$total = $bookings ? $bookings->num_rows : 0;
?>

<?php if ($viewBooking): ?>
<!-- Single Booking View -->
<div style="margin-bottom:20px;">
  <a href="bookings.php" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Back to Bookings</a>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
  <div class="form-section">
    <h3><i class="fas fa-user"></i> Customer Details</h3>
    <table class="admin-table"><tbody>
      <tr><td style="color:var(--text-muted);">Name</td><td style="font-weight:600;"><?= htmlspecialchars($viewBooking['customer_name']) ?></td></tr>
      <tr><td style="color:var(--text-muted);">Phone</td><td><a href="tel:<?= $viewBooking['customer_phone'] ?>" style="color:var(--gold);"><?= $viewBooking['customer_phone'] ?></a></td></tr>
      <tr><td style="color:var(--text-muted);">Email</td><td><?= htmlspecialchars($viewBooking['customer_email'] ?: '—') ?></td></tr>
      <tr><td style="color:var(--text-muted);">Booking Ref</td><td style="color:var(--gold);font-weight:600;"><?= $viewBooking['booking_ref'] ?></td></tr>
    </tbody></table>
  </div>
  <div class="form-section">
    <h3><i class="fas fa-calendar-alt"></i> Appointment Details</h3>
    <table class="admin-table"><tbody>
      <tr><td style="color:var(--text-muted);">Service</td><td><?= htmlspecialchars($viewBooking['service_name'] ?: '—') ?></td></tr>
      <tr><td style="color:var(--text-muted);">Date</td><td><?= date('D, d M Y', strtotime($viewBooking['booking_date'])) ?></td></tr>
      <tr><td style="color:var(--text-muted);">Time Slot</td><td style="color:var(--gold);"><?= $viewBooking['time_slot'] ?></td></tr>
      <tr><td style="color:var(--text-muted);">Status</td><td><span class="status-badge status-<?= $viewBooking['status'] ?>"><?= ucfirst($viewBooking['status']) ?></span></td></tr>
      <tr><td style="color:var(--text-muted);">Payment Mode</td><td><?= ucfirst(str_replace('_',' ',$viewBooking['payment_mode'])) ?></td></tr>
      <tr><td style="color:var(--text-muted);">Notes</td><td><?= htmlspecialchars($viewBooking['notes'] ?: '—') ?></td></tr>
    </tbody></table>
  </div>
</div>
<div class="action-btns no-print" style="margin-top:8px;">
  <a href="billing.php?booking_id=<?= $viewBooking['id'] ?>" class="btn btn-gold"><i class="fas fa-file-invoice-dollar"></i> Create Bill</a>
  <?php if ($viewBooking['status'] !== 'completed'): ?>
  <form method="POST" style="display:inline;">
    <input type="hidden" name="booking_id" value="<?= $viewBooking['id'] ?>">
    <input type="hidden" name="action" value="complete">
    <button type="submit" class="btn btn-outline"><i class="fas fa-check"></i> Mark Completed</button>
  </form>
  <?php endif; ?>
  <?php if (!in_array($viewBooking['status'], ['cancelled','completed'])): ?>
  <form method="POST" style="display:inline;" onsubmit="return confirm('Cancel this booking?')">
    <input type="hidden" name="booking_id" value="<?= $viewBooking['id'] ?>">
    <input type="hidden" name="action" value="cancel">
    <input type="hidden" name="cancel_reason" value="Cancelled by admin">
    <button type="submit" class="btn btn-red"><i class="fas fa-times"></i> Cancel</button>
  </form>
  <?php endif; ?>
</div>

<?php else: ?>
<!-- Bookings List -->
<div class="admin-table-wrap">
  <div class="admin-table-header">
    <h3><i class="fas fa-calendar-check" style="color:var(--gold);margin-right:8px;"></i>
      <?= $filter==='today' ? "Today's Bookings" : ($filter==='upcoming' ? 'Upcoming Bookings' : 'All Bookings') ?>
      <span style="font-size:.8rem;color:var(--text-muted);font-weight:400;margin-left:8px;">(<?= $total ?> records)</span>
    </h3>
    <div class="action-btns no-print">
      <a href="bookings.php" class="btn btn-dark btn-sm">All</a>
      <a href="bookings.php?filter=today" class="btn btn-<?= $filter==='today'?'gold':'dark' ?> btn-sm">Today</a>
      <a href="bookings.php?filter=upcoming" class="btn btn-<?= $filter==='upcoming'?'gold':'dark' ?> btn-sm">Upcoming</a>
    </div>
  </div>
  <!-- Search/Filter Bar -->
  <div style="padding:16px 20px;border-bottom:var(--border-gold);" class="no-print">
    <form method="GET" class="search-bar">
      <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, phone, ref...">
      <select name="status">
        <option value="">All Status</option>
        <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
        <option value="confirmed" <?= $status==='confirmed'?'selected':'' ?>>Confirmed</option>
        <option value="completed" <?= $status==='completed'?'selected':'' ?>>Completed</option>
        <option value="cancelled" <?= $status==='cancelled'?'selected':'' ?>>Cancelled</option>
      </select>
      <input type="date" name="date_from" value="<?= $dateF ?>" title="From Date">
      <input type="date" name="date_to" value="<?= $dateT ?>" title="To Date">
      <button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-search"></i> Filter</button>
      <a href="bookings.php" class="btn btn-dark btn-sm"><i class="fas fa-times"></i> Clear</a>
    </form>
  </div>
  <div style="overflow-x:auto;">
  <table class="admin-table">
    <thead>
      <tr><th>Ref</th><th>Client</th><th>Service</th><th>Date</th><th>Slot</th><th>Status</th><th>Payment</th><th class="no-print">Actions</th></tr>
    </thead>
    <tbody>
      <?php if ($bookings && $bookings->num_rows > 0): ?>
        <?php while ($b = $bookings->fetch_assoc()): ?>
        <tr>
          <td style="color:var(--gold);font-weight:600;font-size:.78rem;"><?= $b['booking_ref'] ?></td>
          <td>
            <div style="font-weight:600;color:var(--white);"><?= htmlspecialchars($b['customer_name']) ?></div>
            <div style="font-size:.72rem;color:var(--text-muted);"><?= $b['customer_phone'] ?></div>
          </td>
          <td style="font-size:.82rem;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($b['service_name'] ?: '—') ?></td>
          <td style="white-space:nowrap;"><?= date('d M Y', strtotime($b['booking_date'])) ?></td>
          <td style="color:var(--gold);white-space:nowrap;"><?= $b['time_slot'] ?></td>
          <td><span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
          <td style="font-size:.78rem;"><?= ucfirst(str_replace('_',' ',$b['payment_mode'])) ?></td>
          <td class="no-print">
            <div class="action-btns">
              <a href="bookings.php?view=<?= $b['id'] ?>" class="btn btn-outline btn-sm" title="View"><i class="fas fa-eye"></i></a>
              <a href="billing.php?booking_id=<?= $b['id'] ?>" class="btn btn-gold btn-sm" title="Create Bill"><i class="fas fa-receipt"></i></a>
              <?php if (!in_array($b['status'],['cancelled','completed'])): ?>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Mark as completed?')">
                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                <input type="hidden" name="action" value="complete">
                <button type="submit" class="btn btn-dark btn-sm" title="Complete"><i class="fas fa-check"></i></button>
              </form>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Cancel this booking?')">
                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                <input type="hidden" name="action" value="cancel">
                <input type="hidden" name="cancel_reason" value="Cancelled by admin">
                <button type="submit" class="btn btn-red btn-sm" title="Cancel"><i class="fas fa-times"></i></button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:40px;">No bookings found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  </div>
</div>
<?php endif; ?>

<?php require_once '_footer.php'; ?>
