<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$search=trim($_GET['q']??'');$status=$_GET['status']??'';
$sql="SELECT b.booking_id,b.quantity,b.total_price,b.payment_method,b.booking_status,b.booked_at,u.full_name,u.email,tc.category_name,c.title AS concert_title,c.event_date FROM bookings b JOIN users u ON b.user_id=u.user_id JOIN ticket_categories tc ON b.category_id=tc.category_id JOIN concerts c ON tc.concert_id=c.concert_id WHERE 1=1";
$params=[];
if($search){$sql.=" AND (u.full_name LIKE ? OR c.title LIKE ? OR u.email LIKE ?)";$params[]="%$search%";$params[]="%$search%";$params[]="%$search%";}
if($status){$sql.=" AND b.booking_status=?";$params[]=$status;}
$sql.=" ORDER BY b.booked_at DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$bookings=$stmt->fetchAll();
$totalRevenue=array_sum(array_column(array_filter($bookings,fn($b)=>$b['booking_status']==='confirmed'),'total_price'));
$pageTitle='All Bookings — ConcertGo Admin';
require_once '../includes/header.php';
?>
<div class="container-fluid" style="padding:1.5rem 1.5rem 0;position:relative;z-index:1">
<div class="admin-wrap">
  <?php require_once 'admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="page-header">
      <div><p class="section-eyebrow">Management</p><h2 class="page-title">All Bookings</h2></div>
      <div style="text-align:right;font-size:.82rem;color:var(--muted)"><?= count($bookings) ?> booking(s)<br><span style="color:var(--gold);font-weight:600;font-size:1rem">MYR <?= number_format($totalRevenue,2) ?></span> revenue</div>
    </div>
    <div class="filter-bar">
      <form method="get" style="display:flex;flex-wrap:wrap;gap:.5rem;align-items:center">
        <input type="text" name="q" class="filter-input" style="width:220px" placeholder="Search customer or concert..." value="<?= htmlspecialchars($search) ?>">
        <select name="status" class="filter-select">
          <option value="">All Statuses</option>
          <option value="confirmed" <?= $status==='confirmed'?'selected':'' ?>>Confirmed</option>
          <option value="cancelled" <?= $status==='cancelled'?'selected':'' ?>>Cancelled</option>
        </select>
        <button type="submit" class="btn-primary-cg" style="padding:.5rem 1rem;font-size:.85rem"><i class="bi bi-search me-1"></i>Filter</button>
        <a href="/concertgo/admin/bookings.php" class="btn-outline-cg" style="padding:.5rem 1rem;font-size:.85rem">Clear</a>
      </form>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>#</th><th>Customer</th><th>Concert</th><th>Zone</th><th>Qty</th><th>Total (MYR)</th><th>Payment</th><th>Status</th><th>Booked At</th></tr></thead>
        <tbody>
          <?php if(!$bookings): ?><tr><td colspan="9" style="text-align:center;color:var(--muted);padding:3rem">No bookings found.</td></tr><?php endif; ?>
          <?php foreach($bookings as $b): ?>
          <tr>
            <td style="color:var(--muted)"><?= $b['booking_id'] ?></td>
            <td><div style="font-weight:500"><?= htmlspecialchars($b['full_name']) ?></div><div style="font-size:.75rem;color:var(--muted)"><?= htmlspecialchars($b['email']) ?></div></td>
            <td><div><?= htmlspecialchars(mb_strimwidth($b['concert_title'],0,22,'…')) ?></div><div style="font-size:.75rem;color:var(--muted)"><?= date('d M Y',strtotime($b['event_date'])) ?></div></td>
            <td><span class="badge-zone"><?= htmlspecialchars($b['category_name']) ?></span></td>
            <td><?= $b['quantity'] ?></td>
            <td style="color:var(--gold);font-weight:600"><?= number_format($b['total_price'],2) ?></td>
            <td style="color:var(--muted);font-size:.82rem"><?= htmlspecialchars($b['payment_method']) ?></td>
            <td><?php if($b['booking_status']==='confirmed'): ?><span class="badge-confirmed-cg">Confirmed</span><?php else: ?><span class="badge-cancelled-cg">Cancelled</span><?php endif; ?></td>
            <td style="color:var(--muted);font-size:.78rem;white-space:nowrap"><?= date('d M Y, g:i A',strtotime($b['booked_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
