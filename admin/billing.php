<?php
$pageTitle = 'Create Bill';
require_once '_header.php';

// Fetch services & employees for dropdowns
$allServices  = $db->query("SELECT id,category,service_name,price_min,price_max FROM services WHERE active=1 ORDER BY category,service_name");
$allServicesArr = [];
while ($s = $allServices->fetch_assoc()) $allServicesArr[] = $s;

$allEmployees = $db->query("SELECT id,emp_code,name FROM employees WHERE active=1 ORDER BY name");
$allEmpArr = [];
while ($e = $allEmployees->fetch_assoc()) $allEmpArr[] = $e;

// Pre-fill from booking
$booking = null;
if (!empty($_GET['booking_id'])) {
    $bid = (int)$_GET['booking_id'];
    $br = $db->query("SELECT * FROM bookings WHERE id=$bid");
    $booking = $br ? $br->fetch_assoc() : null;
}

// Save bill
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'save_bill') {
    $custName   = $db->real_escape_string($_POST['customer_name'] ?? '');
    $custPhone  = $db->real_escape_string($_POST['customer_phone'] ?? '');
    $empId      = (int)($_POST['employee_id'] ?? 0);
    $empCode    = $db->real_escape_string($_POST['employee_code'] ?? '');
    $empName    = $db->real_escape_string($_POST['employee_name'] ?? '');
    $billDate   = $db->real_escape_string($_POST['bill_date'] ?? date('Y-m-d'));
    $discount   = (float)($_POST['discount'] ?? 0);
    $gst        = (float)($_POST['gst'] ?? 0);
    $payMode    = $db->real_escape_string($_POST['payment_mode'] ?? 'cash');
    $notes      = $db->real_escape_string($_POST['notes'] ?? '');
    $bookingId  = (int)($_POST['booking_id'] ?? 0);
    $services   = $_POST['svc_name'] ?? [];
    $qty        = $_POST['svc_qty'] ?? [];
    $prices     = $_POST['svc_price'] ?? [];
    $billNo     = generateBillNo();
    $subtotal   = 0;
    foreach ($prices as $i => $p) {
        $q = (int)($qty[$i] ?? 1);
        $subtotal += (float)$p * $q;
    }
    $total = $subtotal - $discount + $gst;
    $stmt = $db->prepare("INSERT INTO bills (bill_no,booking_id,customer_name,customer_phone,employee_id,employee_name,employee_code,bill_date,subtotal,discount,gst,total,payment_mode,payment_status,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'".addslashes($payMode)."','paid',?)");
    $stmt->bind_param("sisssissddds", $billNo,$bookingId,$custName,$custPhone,$empId,$empName,$empCode,$billDate,$subtotal,$discount,$gst,$total,$notes);
    $stmt->execute();
    $billId = $db->insert_id;
    $stmt->close();
    // Save line items
    foreach ($services as $i => $svcName) {
        if (!trim($svcName)) continue;
        $q = (int)($qty[$i] ?? 1);
        $p = (float)($prices[$i] ?? 0);
        $tot = $q * $p;
        $sn = $db->real_escape_string($svcName);
        $db->query("INSERT INTO bill_items (bill_id,service_name,quantity,unit_price,total_price) VALUES ($billId,'$sn',$q,$p,$tot)");
    }
    // Update booking status if tied
    if ($bookingId) {
        $db->query("UPDATE bookings SET status='completed',payment_status='paid',payment_mode='$payMode',amount=$total WHERE id=$bookingId");
    }
    header("Location: bill_print.php?id=$billId");
    exit;
}
?>

<div style="margin-bottom:20px;display:flex;gap:12px;align-items:center;">
  <a href="<?= $booking ? 'bookings.php?view='.$booking['id'] : 'bills.php' ?>" class="btn btn-dark btn-sm no-print">
    <i class="fas fa-arrow-left"></i> Back
  </a>
  <h2 style="font-size:1.2rem;">
    <?= $booking ? 'Bill for: <span style="color:var(--gold);">'.htmlspecialchars($booking['customer_name']).'</span>' : 'New Bill' ?>
  </h2>
</div>

<form method="POST" id="billForm">
  <input type="hidden" name="action" value="save_bill">
  <input type="hidden" name="booking_id" value="<?= $booking['id'] ?? 0 ?>">

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <!-- Customer Info -->
    <div class="form-section">
      <h3><i class="fas fa-user"></i> Customer Information</h3>
      <div class="form-group">
        <label>Customer Name *</label>
        <input type="text" name="customer_name" value="<?= htmlspecialchars($booking['customer_name'] ?? '') ?>" required placeholder="Full name">
      </div>
      <div class="form-group">
        <label>Mobile Number</label>
        <input type="tel" name="customer_phone" value="<?= htmlspecialchars($booking['customer_phone'] ?? '') ?>" placeholder="10-digit mobile">
      </div>
      <div class="form-group">
        <label>Bill Date *</label>
        <input type="date" name="bill_date" value="<?= date('Y-m-d') ?>" required>
      </div>
      <?php if ($booking): ?>
      <div style="background:rgba(201,168,76,.08);border:var(--border-gold);border-radius:4px;padding:12px;font-size:.82rem;">
        <div style="color:var(--gold);font-weight:600;margin-bottom:6px;">Booking: <?= $booking['booking_ref'] ?></div>
        <div style="color:var(--text-muted);">Service: <?= htmlspecialchars($booking['service_name'] ?: '—') ?></div>
        <div style="color:var(--text-muted);">Date: <?= date('d M Y', strtotime($booking['booking_date'])) ?> @ <?= $booking['time_slot'] ?></div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Employee Info -->
    <div class="form-section">
      <h3><i class="fas fa-user-tie"></i> Service Provider</h3>
      <div class="form-group">
        <label>Employee</label>
        <select name="employee_id" id="empSelect" onchange="fillEmployee(this)">
          <option value="">— Select Employee —</option>
          <?php foreach ($allEmpArr as $emp): ?>
          <option value="<?= $emp['id'] ?>" data-code="<?= htmlspecialchars($emp['emp_code']) ?>" data-name="<?= htmlspecialchars($emp['name']) ?>"><?= htmlspecialchars($emp['name']) ?> (<?= $emp['emp_code'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Employee Name</label>
        <input type="text" name="employee_name" id="empName" placeholder="Auto-filled or enter manually">
      </div>
      <div class="form-group">
        <label>Employee Code</label>
        <input type="text" name="employee_code" id="empCode" placeholder="Auto-filled or enter manually">
      </div>
      <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" rows="2" placeholder="Any notes for this bill..."></textarea>
      </div>
    </div>
  </div>

  <!-- Services / Bill Items -->
  <div class="form-section">
    <h3><i class="fas fa-list"></i> Services Provided</h3>
    <table class="bill-items-table" id="itemsTable">
      <thead>
        <tr>
          <th style="width:45%;">Service Name</th>
          <th style="width:15%;">Qty</th>
          <th style="width:20%;">Price (₹)</th>
          <th style="width:15%;">Total</th>
          <th style="width:5%;" class="no-print"></th>
        </tr>
      </thead>
      <tbody id="itemsBody">
        <?php
        // Pre-fill service from booking
        $preService = $booking['service_name'] ?? '';
        $prePrice   = '';
        if ($booking && $booking['service_id']) {
            $sr = $db->query("SELECT price_min FROM services WHERE id=".(int)$booking['service_id']);
            if ($sr) $prePrice = $sr->fetch_row()[0] ?? '';
        }
        ?>
        <tr class="item-row">
          <td>
            <select class="svc-select" onchange="fillPrice(this)" style="width:100%;margin-bottom:4px;">
              <option value="">— Select from list —</option>
              <?php foreach ($allServicesArr as $s): ?>
              <option value="<?= htmlspecialchars($s['service_name']) ?>" data-price="<?= $s['price_min'] ?>"><?= htmlspecialchars($s['service_name']) ?> (₹<?= number_format($s['price_min']) ?>)</option>
              <?php endforeach; ?>
            </select>
            <input type="text" name="svc_name[]" placeholder="Or type service name" value="<?= htmlspecialchars($preService) ?>" required>
          </td>
          <td><input type="number" name="svc_qty[]" value="1" min="1" class="qty-input" oninput="calcRow(this)"></td>
          <td><input type="number" name="svc_price[]" value="<?= $prePrice ?>" min="0" step="0.01" class="price-input" oninput="calcRow(this)"></td>
          <td class="row-total" style="color:var(--gold);font-weight:600;text-align:center;">₹0</td>
          <td><button type="button" class="btn btn-red btn-sm" onclick="removeRow(this)" title="Remove"><i class="fas fa-times"></i></button></td>
        </tr>
      </tbody>
    </table>
    <button type="button" class="btn btn-outline btn-sm" onclick="addRow()">
      <i class="fas fa-plus"></i> Add Service
    </button>
  </div>

  <!-- Payment & Totals -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">
    <div class="form-section">
      <h3><i class="fas fa-credit-card"></i> Payment Details</h3>
      <div class="form-group">
        <label>Payment Mode *</label>
        <select name="payment_mode" required>
          <option value="cash">💵 Cash</option>
          <option value="upi">📱 UPI / GPay / PhonePe</option>
          <option value="card">💳 Debit / Credit Card</option>
          <option value="net_banking">🏦 Net Banking</option>
          <option value="wallet">👛 Paytm / Wallet</option>
          <option value="cheque">📋 Cheque</option>
          <option value="mixed">🔀 Mixed (Cash + Digital)</option>
        </select>
      </div>
      <div class="form-group">
        <label>Discount (₹)</label>
        <input type="number" name="discount" id="discountInput" value="0" min="0" oninput="calcTotals()">
      </div>
      <div class="form-group">
        <label>GST / Tax (₹)</label>
        <input type="number" name="gst" id="gstInput" value="0" min="0" oninput="calcTotals()">
      </div>
    </div>
    <div>
      <div class="totals-box">
        <div class="totals-row"><span>Subtotal</span><span id="subtotalDisp">₹0</span></div>
        <div class="totals-row"><span>Discount</span><span id="discountDisp" style="color:#e74c3c;">- ₹0</span></div>
        <div class="totals-row"><span>GST / Tax</span><span id="gstDisp">+ ₹0</span></div>
        <div class="totals-row grand"><span>GRAND TOTAL</span><span id="totalDisp">₹0</span></div>
      </div>
      <div style="margin-top:20px;display:flex;flex-direction:column;gap:10px;">
        <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:14px;">
          <i class="fas fa-save"></i> Save & Print Bill
        </button>
        <button type="button" class="btn btn-outline" onclick="window.print()">
          <i class="fas fa-print"></i> Print Preview
        </button>
      </div>
    </div>
  </div>
</form>

<script>
const allServices = <?= json_encode($allServicesArr) ?>;
const allEmps = <?= json_encode($allEmpArr) ?>;

function fillEmployee(sel) {
  const opt = sel.options[sel.selectedIndex];
  document.getElementById('empName').value = opt.dataset.name || '';
  document.getElementById('empCode').value = opt.dataset.code || '';
}

function fillPrice(sel) {
  const row = sel.closest('.item-row');
  const price = sel.options[sel.selectedIndex].dataset.price || '';
  const nameInput = row.querySelector('input[name="svc_name[]"]');
  nameInput.value = sel.value;
  row.querySelector('.price-input').value = price;
  calcRow(row.querySelector('.qty-input'));
}

function calcRow(inp) {
  const row = inp.closest('.item-row');
  const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
  const price = parseFloat(row.querySelector('.price-input').value) || 0;
  row.querySelector('.row-total').textContent = '₹' + (qty * price).toFixed(2);
  calcTotals();
}

function calcTotals() {
  let sub = 0;
  document.querySelectorAll('.item-row').forEach(r => {
    const q = parseFloat(r.querySelector('.qty-input').value) || 0;
    const p = parseFloat(r.querySelector('.price-input').value) || 0;
    sub += q * p;
  });
  const disc = parseFloat(document.getElementById('discountInput').value) || 0;
  const gst  = parseFloat(document.getElementById('gstInput').value) || 0;
  const total = sub - disc + gst;
  document.getElementById('subtotalDisp').textContent = '₹' + sub.toFixed(2);
  document.getElementById('discountDisp').textContent = '- ₹' + disc.toFixed(2);
  document.getElementById('gstDisp').textContent = '+ ₹' + gst.toFixed(2);
  document.getElementById('totalDisp').textContent = '₹' + total.toFixed(2);
}

function addRow() {
  const opts = allServices.map(s => `<option value="${s.service_name}" data-price="${s.price_min}">${s.service_name} (₹${parseInt(s.price_min).toLocaleString()})</option>`).join('');
  const row = document.createElement('tr');
  row.className = 'item-row';
  row.innerHTML = `
    <td>
      <select class="svc-select" onchange="fillPrice(this)" style="width:100%;margin-bottom:4px;">
        <option value="">— Select from list —</option>${opts}
      </select>
      <input type="text" name="svc_name[]" placeholder="Or type service name">
    </td>
    <td><input type="number" name="svc_qty[]" value="1" min="1" class="qty-input" oninput="calcRow(this)"></td>
    <td><input type="number" name="svc_price[]" value="" min="0" step="0.01" class="price-input" oninput="calcRow(this)"></td>
    <td class="row-total" style="color:var(--gold);font-weight:600;text-align:center;">₹0</td>
    <td><button type="button" class="btn btn-red btn-sm" onclick="removeRow(this)"><i class="fas fa-times"></i></button></td>`;
  document.getElementById('itemsBody').appendChild(row);
}

function removeRow(btn) {
  const rows = document.querySelectorAll('.item-row');
  if (rows.length > 1) { btn.closest('.item-row').remove(); calcTotals(); }
}

// Calc on load
document.addEventListener('DOMContentLoaded', calcTotals);
</script>

<?php require_once '_footer.php'; ?>
