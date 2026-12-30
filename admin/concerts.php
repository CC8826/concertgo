<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='delete') {
    verifyCsrf(); $cid=(int)($_POST['concert_id']??0);
    $check=$pdo->prepare("SELECT COUNT(*) FROM bookings b JOIN ticket_categories tc ON b.category_id=tc.category_id WHERE tc.concert_id=? AND b.booking_status='confirmed'"); $check->execute([$cid]);
    if ($check->fetchColumn()>0) { setFlash('error','Cannot delete: active bookings exist.'); }
    else { $pdo->prepare("DELETE FROM concerts WHERE concert_id=?")->execute([$cid]); setFlash('success','Concert deleted.'); }
    header('Location: /concertgo/admin/concerts.php'); exit;
}
$concerts=$pdo->query("SELECT c.*,u.full_name AS admin_name,(SELECT COUNT(*) FROM ticket_categories WHERE concert_id=c.concert_id) AS zone_count FROM concerts c JOIN users u ON c.created_by=u.user_id ORDER BY c.event_date DESC")->fetchAll();
$pageTitle='Manage Concerts — ConcertGo Admin';
require_once '../includes/header.php';
?>
<div class="container-fluid" style="padding:1.5rem 1.5rem 0;position:relative;z-index:1">
<div class="admin-wrap">
  <?php require_once 'admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="page-header">
      <div><p class="section-eyebrow">Management</p><h2 class="page-title">Concerts</h2></div>
      <a href="/concertgo/admin/concert_form.php" class="btn-primary-cg"><i class="bi bi-plus-lg me-1"></i>Add Concert</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>#</th><th>Title</th><th>Artist</th><th>Venue</th><th>Date</th><th>Status</th><th>Zones</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if(!$concerts): ?><tr><td colspan="8" style="text-align:center;color:var(--muted);padding:3rem">No concerts yet.</td></tr><?php endif; ?>
          <?php foreach($concerts as $c): ?>
          <tr>
            <td style="color:var(--muted)"><?= $c['concert_id'] ?></td>
            <td style="font-weight:600"><?= htmlspecialchars($c['title']) ?></td>
            <td style="color:var(--muted)"><?= htmlspecialchars($c['artist']) ?></td>
            <td style="color:var(--muted);font-size:.82rem"><?= htmlspecialchars($c['venue_name']) ?>, <?= htmlspecialchars($c['venue_city']) ?></td>
            <td style="color:var(--muted);white-space:nowrap"><?= date('d M Y',strtotime($c['event_date'])) ?></td>
            <td><span class="badge-status badge-<?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span></td>
            <td><a href="/concertgo/admin/categories.php?concert_id=<?= $c['concert_id'] ?>" class="badge-zone-count"><?= $c['zone_count'] ?> zone(s)</a></td>
            <td>
              <a href="/concertgo/admin/concert_form.php?id=<?= $c['concert_id'] ?>" class="btn-icon btn-icon-edit"><i class="bi bi-pencil"></i></a>
              <form method="post" style="display:inline;margin-left:.25rem">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="concert_id" value="<?= $c['concert_id'] ?>">
                <button type="submit" class="btn-icon btn-icon-del" data-confirm="Delete '<?= htmlspecialchars($c['title']) ?>'?"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
