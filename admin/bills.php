<?php
$pageTitle = 'All Bills';
require_once '_header.php';

$search = $db->real_escape_string($_GET['search'] ?? '');
$dateF  = $db->real_escape_string($_GET['date_from'] ?? '');
$dateT  = $db->real_escape_string($_GET['date_to'] ?? '');
$pay    = $db->real_escape_string($_GET['payment'] ?? '');

$where = '1=1';
if ($search) $where .= " AND (b.customer_name LIKE '%$search%' OR b.customer_phone LIKE '%$search%' OR b.bill_no LIKE '%$search%')";
if ($dateF) $where .= " AND b.bill_date>='$dateF'";
if ($dateT) $where .= " AND b.bill_date<='$dateT'";
if ($pay) $where .= " AND b.payment_mode='$pay'";

$bills = $db->query("SELECT b.*,e.name as emp_name FROM bills b LEFT JOIN employees e ON b.employee_id=e.id WHERE $where ORDER BY b.created_at DESC");
$totalRevenue = $db->query("SELECT COALESCE(SUM(total),0) FROM bills b WHERE $where AND payment_status='paid'")->fetch_row()[0];
?>

<div class="admin-table-wrap">
  <div class="admin-table-header">
    <h3><i class="fas fa-receipt" style="color:var(--gold);margin-right:8px;"></i>All Bills
      &nbsp;<span style="font-size:.8rem;color:var(--text-muted);">Total: <strong style="color:var(--gold);">₹<?= number_format($totalRevenue) ?></strong></span>
    </h3>
    <a href="billing.php" class="btn btn-gold btn-sm"><i class="fas fa-plus"></i> New Bill</a>
  </div>
  <div style="padding:16px 20px;border-bottom:var(--border-gold);" class="no-print">
    <form method="GET" class="search-bar">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search customer, phone, bill no...">
      <input type="date" name="date_from" value="<?= $dateF ?>" title="From">
      <input type="date" name="date_to" value="<?= $dateT ?>" title="To">
      <select name="payment">
        <option value="">All Payments</option>
        <option value="cash" <?= $pay==='cash'?'selected':'' ?>>Cash</option>
        <option value="upi" <?= $pay==='upi'?'selected':'' ?>>UPI</option>
        <option value="card" <?= $pay==='card'?'selected':'' ?>>Card</option>
        <option value="net_banking" <?= $pay==='net_banking'?'selected':'' ?>>Net Banking</option>
        <option value="wallet" <?= $pay==='wallet'?'selected':'' ?>>Wallet</option>
      </select>
      <button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-search"></i></button>
      <a href="bills.php" class="btn btn-dark btn-sm"><i class="fas fa-times"></i></a>
    </form>
  </div>
  <div style="overflow-x:auto;">
  <table class="admin-table">
    <thead>
      <tr><th>Bill No.</th><th>Customer</th><th>Employee</th><th>Date</th><th>Services</th><th>Discount</th><th>Total</th><th>Payment</th><th class="no-print">Actions</th></tr>
    </thead>
    <tbody>
      <?php if ($bills && $bills->num_rows > 0): ?>
        <?php while ($b = $bills->fetch_assoc()): ?>
        <tr>
          <td style="color:var(--gold);font-weight:600;font-size:.8rem;"><?= $b['bill_no'] ?></td>
          <td>
            <div style="font-weight:600;"><?= htmlspecialchars($b['customer_name']) ?></div>
            <div style="font-size:.72rem;color:var(--text-muted);"><?= $b['customer_phone'] ?></div>
          </td>
          <td style="font-size:.82rem;"><?= htmlspecialchars($b['employee_name'] ?: '—') ?><?php if($b['employee_code']): ?><br><span style="font-size:.7rem;color:var(--gold);"><?= $b['employee_code'] ?></span><?php endif; ?></td>
          <td><?= date('d M Y', strtotime($b['bill_date'])) ?></td>
          <td style="font-size:.78rem;color:var(--text-muted);"><?php
            $items = $db->query("SELECT service_name FROM bill_items WHERE bill_id=".$b['id'])->fetch_all(MYSQLI_ASSOC);
            echo implode(', ', array_column($items, 'service_name'));
          ?></td>
          <td style="color:#e74c3c;"><?= $b['discount'] > 0 ? '- ₹'.number_format($b['discount']) : '—' ?></td>
          <td style="color:var(--gold);font-weight:700;">₹<?= number_format($b['total'],2) ?></td>
          <td><span class="status-badge status-paid"><?= ucfirst(str_replace('_',' ',$b['payment_mode'])) ?></span></td>
          <td class="no-print">
            <div class="action-btns">
              <a href="bill_print.php?id=<?= $b['id'] ?>&size=a4" class="btn btn-gold btn-sm" title="Print A4"><i class="fas fa-print"></i> A4</a>
              <a href="bill_print.php?id=<?= $b['id'] ?>&size=a6" class="btn btn-outline btn-sm" title="Print A6"><i class="fas fa-receipt"></i> A6</a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="9" style="text-align:center;color:var(--text-muted);padding:40px;">No bills found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  </div>
</div>

<?php require_once '_footer.php'; ?>
