<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: bills.php'); exit; }

$bill = $db->query("SELECT b.*,e.emp_code as e_code FROM bills b LEFT JOIN employees e ON b.employee_id=e.id WHERE b.id=$id")->fetch_assoc();
if (!$bill) { header('Location: bills.php'); exit; }

$items = $db->query("SELECT * FROM bill_items WHERE bill_id=$id")->fetch_all(MYSQLI_ASSOC);
$size = $_GET['size'] ?? 'a4'; // a4 or a6
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Bill <?= $bill['bill_no'] ?> | Style Trends Studio</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body{background:#f0f0f0;font-family:Arial,sans-serif;}
.bill-wrapper{background:#fff;margin:20px auto;box-shadow:0 4px 20px rgba(0,0,0,.2);}
.bill-a4{max-width:794px;padding:30px 40px;}
.bill-a6{max-width:420px;padding:16px 20px;font-size:12px;}
.bill-header{text-align:center;padding-bottom:16px;border-bottom:2px solid #C9A84C;margin-bottom:16px;}
.bill-header .logo{width:70px;height:70px;border-radius:50%;object-fit:cover;border:2px solid #C9A84C;margin:0 auto 10px;}
.bill-header h1{color:#9A7430;font-size:22px;margin:0;font-family:Georgia,serif;}
.bill-header .sub{color:#888;font-size:11px;letter-spacing:2px;margin:4px 0;}
.bill-header .address{color:#555;font-size:11px;margin:6px 0 0;}
.bill-meta{display:flex;justify-content:space-between;margin:16px 0;padding:12px;background:#f9f4e8;border-radius:4px;}
.bill-meta .col{display:flex;flex-direction:column;gap:4px;}
.bill-meta .label{font-size:10px;color:#888;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
.bill-meta .value{font-size:13px;font-weight:600;color:#333;}
.emp-info{display:flex;justify-content:space-between;background:#fff9ee;border:1px solid #ffe0a0;border-radius:4px;padding:10px 14px;margin-bottom:16px;font-size:12px;}
.bill-table{width:100%;border-collapse:collapse;margin-bottom:12px;}
.bill-table th{background:#C9A84C;color:#000;padding:9px 12px;font-size:11px;letter-spacing:1px;text-align:left;}
.bill-table td{padding:8px 12px;border-bottom:1px solid #eee;font-size:12px;}
.bill-table tr:last-child td{border-bottom:none;}
.totals-section{max-width:260px;margin-left:auto;}
.tot-row{display:flex;justify-content:space-between;padding:6px 0;font-size:12px;border-bottom:1px solid #eee;}
.tot-row:last-child{border-bottom:none;font-size:15px;font-weight:700;color:#9A7430;padding-top:8px;border-top:2px solid #C9A84C;}
.payment-badge{display:inline-block;background:#e8f5e9;color:#2e7d32;padding:4px 12px;border-radius:12px;font-size:11px;font-weight:700;border:1px solid #a5d6a7;}
.bill-footer{text-align:center;border-top:1px dashed #ccc;padding-top:14px;margin-top:16px;font-size:11px;color:#888;}
.bill-footer .tagline{font-size:13px;color:#C9A84C;font-weight:700;margin-bottom:4px;}
.no-print{background:#fff;padding:16px;text-align:center;}
@media print{
  .no-print{display:none!important;}
  body{background:#fff;}
  .bill-wrapper{box-shadow:none;margin:0;}
}
</style>
</head>
<body>

<!-- Print controls -->
<div class="no-print" style="display:flex;justify-content:center;gap:12px;padding:20px;background:#1a1a1a;">
  <button onclick="window.print()" style="background:#C9A84C;color:#000;border:none;padding:10px 24px;border-radius:4px;font-weight:700;cursor:pointer;font-size:.9rem;">
    <i class="fas fa-print"></i> Print / Save PDF
  </button>
  <a href="billing.php" style="background:#333;color:#fff;border:1px solid #555;padding:10px 24px;border-radius:4px;font-weight:600;text-decoration:none;font-size:.9rem;">
    <i class="fas fa-plus"></i> New Bill
  </a>
  <a href="?id=<?= $id ?>&size=<?= $size==='a4'?'a6':'a4' ?>" style="background:#555;color:#fff;border:1px solid #666;padding:10px 24px;border-radius:4px;font-weight:600;text-decoration:none;font-size:.9rem;">
    <i class="fas fa-file"></i> Switch to <?= $size==='a4'?'A6':'A4' ?>
  </a>
  <a href="bills.php" style="background:#222;color:#aaa;border:1px solid #444;padding:10px 24px;border-radius:4px;font-weight:600;text-decoration:none;font-size:.9rem;">
    <i class="fas fa-list"></i> All Bills
  </a>
</div>

<div class="bill-wrapper bill-<?= $size ?>">
  <!-- Header -->
  <div class="bill-header">
    <img src="../assets/images/logo-clean.png" alt="STS Logo" class="logo">
    <h1>STYLE TRENDS STUDIO</h1>
    <p class="sub">✦ UNISEX SALON · HAIR · BEAUTY · MAKEUP · SKIN ✦</p>
    <p class="address">Hatiya Gachhi, Above Killer Showroom, Saharsa, Bihar – 852201 | ☎ 9709864233</p>
  </div>

  <!-- Bill Meta -->
  <div class="bill-meta">
    <div class="col">
      <span class="label">Bill No.</span>
      <span class="value"><?= htmlspecialchars($bill['bill_no']) ?></span>
    </div>
    <div class="col">
      <span class="label">Bill Date</span>
      <span class="value"><?= date('d M Y', strtotime($bill['bill_date'])) ?></span>
    </div>
    <div class="col">
      <span class="label">Customer</span>
      <span class="value"><?= htmlspecialchars($bill['customer_name']) ?></span>
    </div>
    <div class="col">
      <span class="label">Mobile</span>
      <span class="value"><?= htmlspecialchars($bill['customer_phone'] ?: '—') ?></span>
    </div>
  </div>

  <!-- Employee Info -->
  <?php if ($bill['employee_name']): ?>
  <div class="emp-info">
    <div><span style="color:#888;font-size:10px;text-transform:uppercase;letter-spacing:1px;">Service By</span><br><strong><?= htmlspecialchars($bill['employee_name']) ?></strong></div>
    <div><span style="color:#888;font-size:10px;text-transform:uppercase;letter-spacing:1px;">Employee Code</span><br><strong><?= htmlspecialchars($bill['employee_code'] ?: '—') ?></strong></div>
    <div><span style="color:#888;font-size:10px;text-transform:uppercase;letter-spacing:1px;">Payment Mode</span><br>
      <span class="payment-badge"><?= ucfirst(str_replace('_',' ',$bill['payment_mode'])) ?></span>
    </div>
  </div>
  <?php endif; ?>

  <!-- Services Table -->
  <table class="bill-table">
    <thead>
      <tr><th>#</th><th>Service / Item</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Rate (₹)</th><th style="text-align:right;">Amount (₹)</th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $i => $item): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= htmlspecialchars($item['service_name']) ?></td>
        <td style="text-align:center;"><?= $item['quantity'] ?></td>
        <td style="text-align:right;"><?= number_format($item['unit_price'],2) ?></td>
        <td style="text-align:right;font-weight:600;"><?= number_format($item['total_price'],2) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Totals -->
  <div class="totals-section">
    <div class="tot-row"><span>Subtotal</span><span>₹<?= number_format($bill['subtotal'],2) ?></span></div>
    <?php if ($bill['discount'] > 0): ?>
    <div class="tot-row" style="color:#c0392b;"><span>Discount</span><span>- ₹<?= number_format($bill['discount'],2) ?></span></div>
    <?php endif; ?>
    <?php if ($bill['gst'] > 0): ?>
    <div class="tot-row"><span>GST / Tax</span><span>+ ₹<?= number_format($bill['gst'],2) ?></span></div>
    <?php endif; ?>
    <div class="tot-row"><span>GRAND TOTAL</span><span>₹<?= number_format($bill['total'],2) ?></span></div>
  </div>

  <?php if ($bill['notes']): ?>
  <div style="margin-top:14px;padding:10px 14px;background:#f9f9f9;border-left:3px solid #C9A84C;font-size:11px;color:#555;">
    <strong>Note:</strong> <?= htmlspecialchars($bill['notes']) ?>
  </div>
  <?php endif; ?>

  <!-- Footer -->
  <div class="bill-footer">
    <p class="tagline">✦ Thank You for Visiting Style Trends Studio! ✦</p>
    <p>Your beauty is our passion. Visit us again for exclusive offers!</p>
    <p style="margin-top:6px;">★ Free AI Hair Health Checkup on professional services above ₹3,000 ★</p>
    <p style="margin-top:8px;color:#C9A84C;">www.styletrendsstudio.in | @styletrendsstudio</p>
  </div>
</div>

</body>
</html>
