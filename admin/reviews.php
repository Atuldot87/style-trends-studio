<?php
$pageTitle = 'Manage Reviews';
require_once '_header.php';

// Approve/reject
if (isset($_GET['approve'])) {
    $db->query("UPDATE reviews SET approved=1 WHERE id=".(int)$_GET['approve']);
    header('Location: reviews.php'); exit;
}
if (isset($_GET['reject'])) {
    $db->query("DELETE FROM reviews WHERE id=".(int)$_GET['reject']);
    header('Location: reviews.php'); exit;
}

$filter = $_GET['filter'] ?? 'pending';
$where = $filter === 'all' ? '1=1' : ($filter === 'approved' ? 'approved=1' : 'approved=0');
$reviews = $db->query("SELECT * FROM reviews WHERE $where ORDER BY created_at DESC");
?>
<div style="display:flex;gap:8px;margin-bottom:20px;">
  <a href="reviews.php?filter=pending" class="btn btn-<?= $filter==='pending'?'gold':'dark' ?> btn-sm">Pending</a>
  <a href="reviews.php?filter=approved" class="btn btn-<?= $filter==='approved'?'gold':'dark' ?> btn-sm">Approved</a>
  <a href="reviews.php?filter=all" class="btn btn-<?= $filter==='all'?'gold':'dark' ?> btn-sm">All</a>
</div>
<div class="admin-table-wrap">
  <div class="admin-table-header">
    <h3><i class="fas fa-star" style="color:var(--gold);margin-right:8px;"></i>Customer Reviews</h3>
  </div>
  <table class="admin-table">
    <thead><tr><th>Customer</th><th>Rating</th><th>Service</th><th>Review</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if ($reviews && $reviews->num_rows > 0): ?>
        <?php while ($r = $reviews->fetch_assoc()): ?>
        <tr>
          <td><div style="font-weight:600;"><?= htmlspecialchars($r['customer_name']) ?></div><div style="font-size:.72rem;color:var(--text-muted);"><?= $r['customer_phone'] ?: '—' ?></div></td>
          <td><?php for($i=0;$i<$r['rating'];$i++) echo '<i class="fas fa-star" style="color:var(--gold);font-size:.8rem;"></i>'; ?></td>
          <td style="font-size:.78rem;color:var(--gold);"><?= htmlspecialchars($r['service_name'] ?: '—') ?></td>
          <td style="max-width:300px;font-size:.82rem;font-style:italic;color:var(--text-light);">"<?= htmlspecialchars(substr($r['review_text'],0,120)) ?><?= strlen($r['review_text'])>120?'...' :'' ?>"</td>
          <td style="font-size:.78rem;"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
          <td>
            <div class="action-btns">
              <?php if (!$r['approved']): ?>
              <a href="reviews.php?approve=<?= $r['id'] ?>" class="btn btn-gold btn-sm"><i class="fas fa-check"></i> Approve</a>
              <?php else: ?>
              <span class="status-badge status-confirmed">Live</span>
              <?php endif; ?>
              <a href="reviews.php?reject=<?= $r['id'] ?>" class="btn btn-red btn-sm" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:30px;">No reviews found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require_once '_footer.php'; ?>
