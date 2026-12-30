<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();
if (isAdmin()) { header('Location: /concertgo/index.php'); exit; }
$catId = (int)($_GET['category']??0);
if (!$catId) { header('Location: /concertgo/index.php'); exit; }
$stmt = $pdo->prepare("SELECT tc.*, c.title, c.artist, c.venue_name, c.venue_city, c.event_date, c.event_time, c.concert_id, c.status FROM ticket_categories tc JOIN concerts c ON tc.concert_id = c.concert_id WHERE tc.category_id = ?");
$stmt->execute([$catId]); $zone = $stmt->fetch();
if (!$zone || $zone['status']!=='upcoming') { setFlash('error','Zone unavailable.'); header('Location: /concertgo/index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyCsrf();
    $qty=(int)($_POST['quantity']??0); $payment=trim($_POST['payment_method']??'');
    if ($qty<1||$qty>10) $error='Quantity must be between 1 and 10.';
    elseif (!$payment) $error='Please select a payment method.';
    else {
        try {
            $pdo->beginTransaction();
            $lock=$pdo->prepare("SELECT available_seats FROM ticket_categories WHERE category_id=? FOR UPDATE"); $lock->execute([$catId]);
            $avail=$lock->fetchColumn();
            if ($avail<$qty) { $pdo->rollBack(); $error="Only $avail seat(s) remaining."; }
            else {
                $pdo->prepare("INSERT INTO bookings (user_id,category_id,quantity,total_price,payment_method,booking_status) VALUES (?,?,?,?,?,'confirmed')")->execute([$_SESSION['user_id'],$catId,$qty,$zone['price']*$qty,$payment]);
                $bid=$pdo->lastInsertId();
                $pdo->prepare("UPDATE ticket_categories SET available_seats=available_seats-? WHERE category_id=?")->execute([$qty,$catId]);
                $pdo->commit(); setFlash('success',"Booking confirmed! 🎉 Booking ID: #$bid"); header('Location: /concertgo/my_bookings.php'); exit;
            }
        } catch(Exception $e) { $pdo->rollBack(); $error='Booking failed. Please try again.'; }
    }
}
$pageTitle='Book Tickets — '.htmlspecialchars($zone['title']);
require_once 'includes/header.php';
?>
<div class="container" style="padding-top:1.75rem;position:relative;z-index:1">
<div class="breadcrumb-cg">
  <a href="/concertgo/index.php">Home</a>
  <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
  <a href="/concertgo/concert.php?id=<?= $zone['concert_id'] ?>"><?= htmlspecialchars($zone['title']) ?></a>
  <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
  <span>Book Tickets</span>
</div>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="booking-summary">
      <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:.25rem"><?= htmlspecialchars($zone['title']) ?></h5>
      <p style="color:var(--violet2);font-size:.88rem;margin-bottom:.75rem"><i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($zone['artist']) ?></p>
      <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1rem">
        <span class="concert-meta-pill"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($zone['venue_name']) ?></span>
        <span class="concert-meta-pill"><i class="bi bi-calendar3"></i><?= date('d M Y', strtotime($zone['event_date'])) ?></span>
        <span class="concert-meta-pill"><i class="bi bi-clock"></i><?= date('g:i A', strtotime($zone['event_time'])) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding-top:.75rem;border-top:1px solid var(--border)">
        <span class="badge-zone" style="font-size:.85rem;padding:.3rem .8rem"><?= htmlspecialchars($zone['category_name']) ?></span>
        <span id="unit-price" data-price="<?= $zone['price'] ?>" style="font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:700">MYR <?= number_format($zone['price'],2) ?> <span style="font-size:.8rem;font-weight:400;color:var(--muted)">/ ticket</span></span>
      </div>
    </div>

    <?php if ($error): ?><div class="alert-cg-error"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="booking-form-card">
      <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1.25rem"><i class="bi bi-cart-check me-2" style="color:var(--violet2)"></i>Complete Your Booking</h5>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div style="margin-bottom:1rem">
          <label class="form-label-cg">Number of Tickets <span style="color:var(--muted)">(max 10)</span></label>
          <input type="number" id="quantity" name="quantity" class="form-control-cg" min="1" max="<?= min(10,$zone['available_seats']) ?>" value="1" required>
        </div>
        <div style="margin-bottom:1rem">
          <label class="form-label-cg">Payment Method</label>
          <select name="payment_method" class="form-select-cg" required>
            <option value="">— Select —</option>
            <option value="Online Banking">Online Banking (FPX)</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Touch n Go eWallet">Touch 'n Go eWallet</option>
          </select>
        </div>
        <div class="price-breakdown">
          <div class="price-row"><span>Price per ticket</span><span>MYR <?= number_format($zone['price'],2) ?></span></div>
          <div class="price-row price-total"><span>Total</span><span id="total-price">MYR <?= number_format($zone['price'],2) ?></span></div>
        </div>
        <div style="display:flex;flex-direction:column;gap:.6rem">
          <button type="submit" class="btn-primary-cg" style="text-align:center;padding:.8rem"><i class="bi bi-check-circle me-1"></i>Confirm Booking</button>
          <a href="/concertgo/concert.php?id=<?= $zone['concert_id'] ?>" class="btn-outline-cg" style="text-align:center">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
</div><!-- /.container -->
<?php require_once 'includes/footer.php'; ?>
