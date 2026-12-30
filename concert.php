<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: /concertgo/index.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM concerts WHERE concert_id = ?"); $stmt->execute([$id]);
$concert = $stmt->fetch();
if (!$concert) { setFlash('error','Concert not found.'); header('Location: /concertgo/index.php'); exit; }
$zones = $pdo->prepare("SELECT * FROM ticket_categories WHERE concert_id = ? ORDER BY price DESC");
$zones->execute([$id]); $zones = $zones->fetchAll();
$pageTitle = htmlspecialchars($concert['title']).' — ConcertGo';
require_once 'includes/header.php';
$zoneClass = ['VVIP'=>'zone-vvip','VIP'=>'zone-vip','CAT1'=>'zone-cat1','CAT2'=>'zone-cat2','CAT3'=>'zone-cat3','GA'=>'zone-ga'];
?>

<div class="container" style="padding-top:1.75rem;position:relative;z-index:1">
<div class="breadcrumb-cg">
  <a href="/concertgo/index.php">Home</a>
  <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
  <span><?= htmlspecialchars($concert['title']) ?></span>
</div>

<!-- Concert Hero -->
<div class="concert-hero">
  <div class="concert-hero-img">
    <?php if ($concert['poster_img'] && file_exists(__DIR__.'/uploads/'.$concert['poster_img'])): ?>
      <img src="/concertgo/uploads/<?= htmlspecialchars($concert['poster_img']) ?>" style="width:100%;height:100%;object-fit:cover" alt="">
    <?php else: ?>
      <i class="bi bi-music-note-beamed"></i>
    <?php endif; ?>
  </div>
  <div class="concert-hero-body">
    <span class="badge-status badge-<?= $concert['status'] ?>" style="margin-bottom:.75rem;display:inline-block"><?= ucfirst($concert['status']) ?></span>
    <h1 class="concert-hero-title"><?= htmlspecialchars($concert['title']) ?></h1>
    <p class="concert-hero-artist"><i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($concert['artist']) ?></p>
    <div style="display:flex;flex-wrap:wrap;gap:.5rem">
      <span class="concert-meta-pill"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($concert['venue_name']) ?>, <?= htmlspecialchars($concert['venue_city']) ?></span>
      <span class="concert-meta-pill"><i class="bi bi-calendar3"></i><?= date('D, d F Y', strtotime($concert['event_date'])) ?></span>
      <span class="concert-meta-pill"><i class="bi bi-clock"></i><?= date('g:i A', strtotime($concert['event_time'])) ?></span>
    </div>
  </div>
</div>

<!-- Zones -->
<div style="margin-bottom:1.25rem">
  <p class="section-eyebrow">Available Zones</p>
  <h2 class="section-title">Select Your Ticket Zone</h2>
</div>

<?php if (!$zones): ?>
  <div class="empty-state"><i class="bi bi-ticket"></i><p>No ticket zones set up yet.</p></div>
<?php else: ?>
<div class="row g-3">
  <?php foreach ($zones as $z):
    $cls = $zoneClass[strtoupper($z['category_name'])] ?? 'zone-ga';
    $soldOut = $z['available_seats'] <= 0;
    $lowStock = !$soldOut && $z['available_seats'] <= 20;
  ?>
  <div class="col-md-6 col-lg-4">
    <div class="zone-card <?= $cls ?> <?= $soldOut ? 'sold-out' : '' ?>">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.5rem">
        <span class="zone-name"><?= htmlspecialchars($z['category_name']) ?></span>
        <?php if ($soldOut): ?>
          <span class="badge-sold-out">Sold Out</span>
        <?php elseif ($lowStock): ?>
          <span class="badge-seats-low"><i class="bi bi-fire"></i> <?= $z['available_seats'] ?> left</span>
        <?php else: ?>
          <span class="badge-seats-ok"><?= $z['available_seats'] ?> available</span>
        <?php endif; ?>
      </div>
      <div class="zone-price">MYR <?= number_format($z['price'], 2) ?> <span>/ ticket</span></div>
      <div class="zone-seats">Capacity: <?= number_format($z['total_seats']) ?> seats</div>
      <?php if ($soldOut): ?>
        <button class="btn-outline-cg" style="width:100%;opacity:.4" disabled>Sold Out</button>
      <?php elseif (!isLoggedIn()): ?>
        <a href="/concertgo/login.php" class="btn-outline-cg" style="width:100%;text-align:center">Login to Book</a>
      <?php elseif (isAdmin()): ?>
        <button class="btn-outline-cg" style="width:100%;opacity:.5" disabled>Admin View</button>
      <?php else: ?>
        <a href="/concertgo/book.php?category=<?= $z['category_id'] ?>" class="btn-primary-cg" style="width:100%;text-align:center"><i class="bi bi-cart-plus me-1"></i>Book Now</a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

</div><!-- /.container -->
<?php require_once 'includes/footer.php'; ?>
