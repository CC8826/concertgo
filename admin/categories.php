<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$concertId=(int)($_GET['concert_id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'&&($_POST['action']??'')==='delete'){
    verifyCsrf();$catId=(int)($_POST['category_id']??0);
    $check=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE category_id=? AND booking_status='confirmed'");$check->execute([$catId]);
    if($check->fetchColumn()>0){setFlash('error','Cannot delete: active bookings exist.');}
    else{$pdo->prepare("DELETE FROM ticket_categories WHERE category_id=?")->execute([$catId]);setFlash('success','Zone deleted.');}
    header('Location: /concertgo/admin/categories.php'.($concertId?"?concert_id=$concertId":''));exit;
}
$allConcerts=$pdo->query("SELECT concert_id,title FROM concerts ORDER BY event_date DESC")->fetchAll();
$sql="SELECT tc.*,c.title AS concert_title FROM ticket_categories tc JOIN concerts c ON tc.concert_id=c.concert_id";
$params=[];if($concertId){$sql.=" WHERE tc.concert_id=?";$params[]=$concertId;}$sql.=" ORDER BY c.event_date DESC,tc.price DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$categories=$stmt->fetchAll();
$pageTitle='Ticket Zones — ConcertGo Admin';
require_once '../includes/header.php';
?>
<div class="container-fluid" style="padding:1.5rem 1.5rem 0;position:relative;z-index:1">
<div class="admin-wrap">
  <?php require_once 'admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="page-header">
      <div><p class="section-eyebrow">Management</p><h2 class="page-title">Ticket Zones</h2></div>
      <a href="/concertgo/admin/category_form.php<?= $concertId?"?concert_id=$concertId":'' ?>" class="btn-primary-cg"><i class="bi bi-plus-lg me-1"></i>Add Zone</a>
    </div>
    <div class="filter-bar">
      <span style="font-size:.82rem;color:var(--muted);font-weight:600">Filter:</span>
      <form method="get" style="display:flex;gap:.5rem">
        <select name="concert_id" class="filter-select" onchange="this.form.submit()">
          <option value="">— All Concerts —</option>
          <?php foreach($allConcerts as $ac): ?><option value="<?= $ac['concert_id'] ?>" <?= $concertId==$ac['concert_id']?'selected':'' ?>><?= htmlspecialchars($ac['title']) ?></option><?php endforeach; ?>
        </select>
      </form>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>#</th><th>Concert</th><th>Zone</th><th>Price (MYR)</th><th>Total</th><th>Available</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if(!$categories): ?><tr><td colspan="7" style="text-align:center;color:var(--muted);padding:3rem">No zones found.</td></tr><?php endif; ?>
          <?php foreach($categories as $cat): ?>
          <tr>
            <td style="color:var(--muted)"><?= $cat['category_id'] ?></td>
            <td><?= htmlspecialchars($cat['concert_title']) ?></td>
            <td><span class="badge-zone"><?= htmlspecialchars($cat['category_name']) ?></span></td>
            <td style="font-weight:600"><?= number_format($cat['price'],2) ?></td>
            <td style="color:var(--muted)"><?= $cat['total_seats'] ?></td>
            <td><?php if($cat['available_seats']<=0): ?><span class="badge-cancelled-cg">Sold Out</span><?php elseif($cat['available_seats']<=10): ?><span style="color:var(--gold);font-weight:600"><?= $cat['available_seats'] ?></span><?php else: ?><span style="color:#34D399"><?= $cat['available_seats'] ?></span><?php endif; ?></td>
            <td>
              <a href="/concertgo/admin/category_form.php?id=<?= $cat['category_id'] ?>" class="btn-icon btn-icon-edit"><i class="bi bi-pencil"></i></a>
              <form method="post" style="display:inline;margin-left:.25rem">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">
                <button type="submit" class="btn-icon btn-icon-del" data-confirm="Delete '<?= htmlspecialchars($cat['category_name']) ?>' zone?"><i class="bi bi-trash"></i></button>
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
