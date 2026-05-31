<?php
$pageTitle = 'Employee Management';
require_once '_header.php';

$msg = '';
$msgType = 'success';

// Add Employee
if ($_POST['action'] ?? '' === 'add') {
    $code  = $db->real_escape_string(strtoupper(trim($_POST['emp_code'] ?? '')));
    $name  = $db->real_escape_string(trim($_POST['name'] ?? ''));
    $phone = $db->real_escape_string(trim($_POST['phone'] ?? ''));
    $role  = $db->real_escape_string(trim($_POST['role'] ?? 'Stylist'));
    if ($code && $name) {
        $chk = $db->query("SELECT id FROM employees WHERE emp_code='$code'");
        if ($chk->num_rows > 0) {
            $msg = 'Employee code already exists.'; $msgType = 'error';
        } else {
            $db->query("INSERT INTO employees (emp_code,name,phone,role) VALUES ('$code','$name','$phone','$role')");
            $msg = "Employee $name added successfully.";
        }
    } else { $msg = 'Code and Name are required.'; $msgType = 'error'; }
}
// Toggle active
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    $db->query("UPDATE employees SET active = NOT active WHERE id=$tid");
    header('Location: employees.php'); exit;
}
// Delete
if (isset($_GET['delete']) && $_SESSION['admin_role'] === 'superadmin') {
    $did = (int)$_GET['delete'];
    $db->query("DELETE FROM employees WHERE id=$did");
    header('Location: employees.php'); exit;
}

$employees = $db->query("SELECT e.*,(SELECT COUNT(*) FROM bills WHERE employee_id=e.id) as bill_count, (SELECT COALESCE(SUM(total),0) FROM bills WHERE employee_id=e.id AND payment_status='paid') as total_rev FROM employees e ORDER BY e.active DESC, e.name");
?>

<?php if ($msg): ?>
<div style="background:<?= $msgType==='success'?'rgba(39,174,96,.15)':'rgba(192,57,43,.15)' ?>;border:1px solid <?= $msgType==='success'?'#27ae60':'#c0392b' ?>;padding:12px 20px;border-radius:4px;margin-bottom:20px;color:<?= $msgType==='success'?'#2ecc71':'#e74c3c' ?>;display:flex;align-items:center;gap:10px;">
  <i class="fas fa-<?= $msgType==='success'?'check-circle':'exclamation-circle' ?>"></i><?= $msg ?>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px;align-items:start;">
  <!-- Add Employee Form -->
  <div class="form-section">
    <h3><i class="fas fa-user-plus"></i> Add New Employee</h3>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label>Employee Code *</label>
        <input type="text" name="emp_code" placeholder="e.g. STS002" required style="text-transform:uppercase;">
      </div>
      <div class="form-group">
        <label>Full Name *</label>
        <input type="text" name="name" placeholder="Employee full name" required>
      </div>
      <div class="form-group">
        <label>Mobile Number</label>
        <input type="tel" name="phone" placeholder="10-digit mobile">
      </div>
      <div class="form-group">
        <label>Role / Designation</label>
        <select name="role">
          <option>Stylist</option>
          <option>Senior Stylist</option>
          <option>Beautician</option>
          <option>Makeup Artist</option>
          <option>Nail Technician</option>
          <option>Mehandi Artist</option>
          <option>Manager</option>
          <option>Receptionist</option>
        </select>
      </div>
      <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">
        <i class="fas fa-plus"></i> Add Employee
      </button>
    </form>
  </div>

  <!-- Employee Table -->
  <div class="admin-table-wrap">
    <div class="admin-table-header">
      <h3><i class="fas fa-users" style="color:var(--gold);margin-right:8px;"></i>All Staff Members</h3>
    </div>
    <table class="admin-table">
      <thead><tr><th>Code</th><th>Name</th><th>Role</th><th>Phone</th><th>Bills</th><th>Revenue</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if ($employees && $employees->num_rows > 0): ?>
          <?php while ($e = $employees->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--gold);font-weight:700;"><?= htmlspecialchars($e['emp_code']) ?></td>
            <td style="font-weight:600;color:var(--white);"><?= htmlspecialchars($e['name']) ?></td>
            <td style="font-size:.8rem;"><?= htmlspecialchars($e['role']) ?></td>
            <td style="font-size:.82rem;"><?= htmlspecialchars($e['phone'] ?: '—') ?></td>
            <td><?= $e['bill_count'] ?></td>
            <td style="color:var(--gold);">₹<?= number_format($e['total_rev'],0) ?></td>
            <td>
              <?php if ($e['active']): ?>
              <span class="status-badge status-confirmed">Active</span>
              <?php else: ?>
              <span class="status-badge status-cancelled">Inactive</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="action-btns">
                <a href="employees.php?toggle=<?= $e['id'] ?>" class="btn btn-<?= $e['active']?'dark':'outline' ?> btn-sm" title="<?= $e['active']?'Deactivate':'Activate' ?>">
                  <i class="fas fa-<?= $e['active']?'pause':'play' ?>"></i>
                </a>
                <?php if ($_SESSION['admin_role'] === 'superadmin'): ?>
                <a href="employees.php?delete=<?= $e['id'] ?>" class="btn btn-red btn-sm" onclick="return confirm('Delete this employee?')" title="Delete"><i class="fas fa-trash"></i></a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:30px;">No employees found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '_footer.php'; ?>
