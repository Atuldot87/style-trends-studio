<?php
$pageTitle = 'Services & Pricing';
require_once '_header.php';

$msg = ''; $msgType = 'success';

// Add / Edit service
if ($_POST['action'] ?? '' === 'save') {
    $id       = (int)($_POST['id'] ?? 0);
    $cat      = $db->real_escape_string(trim($_POST['category'] ?? ''));
    $name     = $db->real_escape_string(trim($_POST['service_name'] ?? ''));
    $pmin     = (float)($_POST['price_min'] ?? 0);
    $pmax     = $_POST['price_max'] ? (float)$_POST['price_max'] : 'NULL';
    $dur      = (int)($_POST['duration_mins'] ?? 30);
    $gender   = $db->real_escape_string($_POST['gender'] ?? 'unisex');
    if ($cat && $name && $pmin) {
        if ($id) {
            $db->query("UPDATE services SET category='$cat',service_name='$name',price_min=$pmin,price_max=$pmax,duration_mins=$dur,gender='$gender' WHERE id=$id");
            $msg = 'Service updated.';
        } else {
            $db->query("INSERT INTO services (category,service_name,price_min,price_max,duration_mins,gender) VALUES ('$cat','$name',$pmin,$pmax,$dur,'$gender')");
            $msg = 'Service added.';
        }
    } else { $msg = 'Category, name and price are required.'; $msgType='error'; }
}
if ($_GET['toggle'] ?? '') {
    $tid = (int)$_GET['toggle'];
    $db->query("UPDATE services SET active = NOT active WHERE id=$tid");
    header('Location: services.php'); exit;
}

$editSvc = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $editSvc = $db->query("SELECT * FROM services WHERE id=$eid")->fetch_assoc();
}

// Get services grouped
$allSvcs = $db->query("SELECT * FROM services ORDER BY category,service_name");
$grouped = [];
while ($s = $allSvcs->fetch_assoc()) $grouped[$s['category']][] = $s;
?>

<?php if ($msg): ?>
<div style="background:<?= $msgType==='success'?'rgba(39,174,96,.15)':'rgba(192,57,43,.15)' ?>;border:1px solid <?= $msgType==='success'?'#27ae60':'#c0392b' ?>;padding:12px 20px;border-radius:4px;margin-bottom:20px;color:<?= $msgType==='success'?'#2ecc71':'#e74c3c' ?>;">
  <?= $msg ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start;">
  <!-- Add/Edit Form -->
  <div class="form-section" style="position:sticky;top:70px;">
    <h3><i class="fas fa-<?= $editSvc?'edit':'plus' ?>"></i> <?= $editSvc?'Edit':'Add New' ?> Service</h3>
    <form method="POST">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= $editSvc['id'] ?? 0 ?>">
      <div class="form-group">
        <label>Category *</label>
        <input type="text" name="category" value="<?= htmlspecialchars($editSvc['category'] ?? '') ?>" placeholder="e.g. Hair Cut Style (Men)" required list="catList">
        <datalist id="catList">
          <?php foreach (array_keys($grouped) as $c): ?>
          <option value="<?= htmlspecialchars($c) ?>">
          <?php endforeach; ?>
        </datalist>
      </div>
      <div class="form-group">
        <label>Service Name *</label>
        <input type="text" name="service_name" value="<?= htmlspecialchars($editSvc['service_name'] ?? '') ?>" placeholder="Service name" required>
      </div>
      <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Min Price (₹) *</label>
          <input type="number" name="price_min" value="<?= $editSvc['price_min'] ?? '' ?>" placeholder="e.g. 500" min="0" required>
        </div>
        <div class="form-group">
          <label>Max Price (₹)</label>
          <input type="number" name="price_max" value="<?= $editSvc['price_max'] ?? '' ?>" placeholder="Optional">
        </div>
      </div>
      <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group">
          <label>Duration (mins)</label>
          <input type="number" name="duration_mins" value="<?= $editSvc['duration_mins'] ?? 30 ?>" min="5">
        </div>
        <div class="form-group">
          <label>For</label>
          <select name="gender">
            <option value="unisex" <?= ($editSvc['gender']??'')==='unisex'?'selected':'' ?>>Unisex</option>
            <option value="male" <?= ($editSvc['gender']??'')==='male'?'selected':'' ?>>Men Only</option>
            <option value="female" <?= ($editSvc['gender']??'')==='female'?'selected':'' ?>>Women Only</option>
          </select>
        </div>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-gold" style="flex:1;justify-content:center;">
          <i class="fas fa-save"></i> <?= $editSvc?'Update':'Add' ?> Service
        </button>
        <?php if ($editSvc): ?>
        <a href="services.php" class="btn btn-dark" style="padding:12px 16px;"><i class="fas fa-times"></i></a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Services Table -->
  <div>
    <?php foreach ($grouped as $cat => $svcs): ?>
    <div class="admin-table-wrap" style="margin-bottom:20px;">
      <div class="admin-table-header">
        <h3 style="font-size:.85rem;"><?= htmlspecialchars($cat) ?> <span style="font-weight:400;color:var(--text-muted);">(<?= count($svcs) ?>)</span></h3>
      </div>
      <table class="admin-table">
        <thead><tr><th>Service</th><th>Price</th><th>Duration</th><th>For</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($svcs as $s): ?>
          <tr style="<?= !$s['active']?'opacity:.5':'' ?>">
            <td style="font-weight:<?= $s['active']?'500':'400' ?>;"><?= htmlspecialchars($s['service_name']) ?></td>
            <td style="color:var(--gold);"><?= formatPrice($s['price_min'],$s['price_max']) ?></td>
            <td style="font-size:.78rem;color:var(--text-muted);"><?= $s['duration_mins'] ?> min</td>
            <td style="font-size:.78rem;"><?= ucfirst($s['gender']) ?></td>
            <td><span class="status-badge status-<?= $s['active']?'confirmed':'cancelled' ?>"><?= $s['active']?'Active':'Inactive' ?></span></td>
            <td>
              <div class="action-btns">
                <a href="services.php?edit=<?= $s['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                <a href="services.php?toggle=<?= $s['id'] ?>" class="btn btn-dark btn-sm"><i class="fas fa-<?= $s['active']?'pause':'play' ?>"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require_once '_footer.php'; ?>
