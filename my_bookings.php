<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();
if (isAdmin()) { header('Location: /concertgo/admin/bookings.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='cancel') {
    verifyCsrf(); $bid=(int)($_POST['booking_id']??0);
    if ($bid) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE ticket_categories tc JOIN bookings b ON b.category_id=tc.category_id SET tc.available_seats=tc.available_seats+b.quantity WHERE b.booking_id=? AND b.user_id=? AND b.booking_status='confirmed'")->execute([$bid,$_SESSION['user_id']]);
            $pdo->prepare("UPDATE bookings SET booking_status='cancelled' WHERE booking_id=? AND user_id=? AND booking_status='confirmed'")->execute([$bid,$_SESSION['user_id']]);
            $pdo->commit(); setFlash('success',"Booking #$bid cancelled and seats restored.");
        } catch(Exception $e) { $pdo->rollBack(); setFlash('error','Cancellation failed.'); }
    }
    header('Location: /concertgo/my_bookings.php'); exit;
}
$stmt=$pdo->prepare("SELECT b.*,tc.category_name,tc.price,c.title,c.artist,c.venue_name,c.venue_city,c.event_date,c.event_time,c.concert_id FROM bookings b JOIN ticket_categories tc ON b.category_id=tc.category_id JOIN concerts c ON tc.concert_id=c.concert_id WHERE b.user_id=? ORDER BY b.booked_at DESC");
$stmt->execute([$_SESSION['user_id']]); $bookings=$stmt->fetchAll();
$pageTitle='My Bookings — ConcertGo';
require_once 'includes/header.php';
?>
<div class="container" style="padding-top:1.75rem;position:relative;z-index:1">
<div class="page-header">
  <div>
    <p class="section-eyebrow">Your Tickets</p>
    <h2 class="page-title">My Bookings</h2>
  </div>
  <a href="/concertgo/index.php" class="btn-primary-cg"><i class="bi bi-plus me-1"></i>Book More</a>
</div>

<?php if (!$bookings): ?>
  <div class="empty-state">
    <i class="bi bi-ticket"></i>
    <p>You haven't booked any tickets yet.</p>
    <a href="/concertgo/index.php" class="btn-primary-cg" style="margin-top:1rem">Browse Concerts</a>
  </div>
<?php else: ?>
  <?php foreach($bookings as $b): ?>
  <div class="booking-card">
    <div class="row align-items-center g-3">
      <div class="col-md-5">
        <div style="display:flex;gap:1rem;align-items:flex-start">
          <div style="width:46px;height:46px;border-radius:10px;background:rgba(124,58,237,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi bi-music-note-beamed" style="color:var(--violet2)"></i>
          </div>
          <div>
            <div class="booking-concert-title"><?= htmlspecialchars($b['title']) ?></div>
            <div class="booking-meta">
              <div><i class="bi bi-person-fill"></i><?= htmlspecialchars($b['artist']) ?></div>
              <div><i class="bi bi-geo-alt"></i><?= htmlspecialchars($b['venue_name']) ?></div>
              <div><i class="bi bi-calendar3"></i><?= date('d M Y', strtotime($b['event_date'])) ?> &nbsp;<i class="bi bi-clock"></i><?= date('g:i A', strtotime($b['event_time'])) ?></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="booking-meta" style="line-height:2">
          <div><strong style="color:var(--white)">Zone:</strong> <span class="badge-zone"><?= htmlspecialchars($b['category_name']) ?></span></div>
          <div><strong style="color:var(--white)">Qty:</strong> <?= $b['quantity'] ?> ticket(s)</div>
          <div><strong style="color:var(--white)">Total:</strong> <span style="color:var(--gold);font-weight:600">MYR <?= number_format($b['total_price'],2) ?></span></div>
          <div><strong style="color:var(--white)">Payment:</strong> <?= htmlspecialchars($b['payment_method']) ?></div>
        </div>
      </div>
      <div class="col-md-3" style="text-align:right">
        <div style="margin-bottom:.5rem">
          <?php if ($b['booking_status']==='confirmed'): ?>
            <span class="badge-confirmed-cg">Confirmed</span>
          <?php else: ?>
            <span class="badge-cancelled-cg">Cancelled</span>
          <?php endif; ?>
        </div>
        <div style="font-size:.75rem;color:var(--muted);margin-bottom:.5rem">
          #<?= $b['booking_id'] ?><br><?= date('d M Y, g:i A', strtotime($b['booked_at'])) ?>
        </div>
        <?php if ($b['booking_status']==='confirmed'): ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <input type="hidden" name="action" value="cancel">
          <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
          <button type="submit" class="btn-danger-cg" data-confirm="Cancel this booking? Seats will be restored.">
            <i class="bi bi-x-circle me-1"></i>Cancel
          </button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>
</div><!-- /.container -->
<?php require_once 'includes/footer.php'; ?>
