<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$upcomingCount  = $pdo->query("SELECT COUNT(*) FROM concerts WHERE status='upcoming'")->fetchColumn();
$confirmedBooks = $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status='confirmed'")->fetchColumn();
$totalUsers     = $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$totalRevenue   = (float)$pdo->query("SELECT SUM(total_price) FROM bookings WHERE booking_status='confirmed'")->fetchColumn();
$topConcerts    = $pdo->query("SELECT c.title, c.artist, SUM(b.total_price) AS revenue, COUNT(b.booking_id) AS sales FROM concerts c JOIN ticket_categories tc ON tc.concert_id=c.concert_id JOIN bookings b ON b.category_id=tc.category_id WHERE b.booking_status='confirmed' GROUP BY c.concert_id ORDER BY revenue DESC LIMIT 5")->fetchAll();
$recent         = $pdo->query("SELECT b.booking_id,b.total_price,b.booking_status,b.booked_at,u.full_name,c.title,tc.category_name FROM bookings b JOIN users u ON b.user_id=u.user_id JOIN ticket_categories tc ON b.category_id=tc.category_id JOIN concerts c ON tc.concert_id=c.concert_id ORDER BY b.booked_at DESC LIMIT 6")->fetchAll();
$pageTitle='Admin Dashboard — ConcertGo';
require_once '../includes/header.php';
?>
<div class="container-fluid" style="padding:1.5rem 1.5rem 0;position:relative;z-index:1">
<div class="admin-wrap">
  <?php require_once 'admin_sidebar.php'; ?>
  <div class="admin-content">
    <div style="margin-bottom:1.75rem">
      <p class="section-eyebrow">Overview</p>
      <h2 class="page-title">Dashboard</h2>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <?php
      $stats=[
        ['Upcoming Concerts',$upcomingCount,'bi-calendar-event','rgba(124,58,237,.2)','var(--violet2)'],
        ['Confirmed Bookings',$confirmedBooks,'bi-ticket-perforated','rgba(52,211,153,.15)','#34D399'],
        ['Registered Users',$totalUsers,'bi-people-fill','rgba(96,165,250,.15)','#60A5FA'],
        ['Total Revenue','MYR '.number_format($totalRevenue,2),'bi-cash-coin','rgba(245,158,11,.15)','var(--gold)'],
      ];
      foreach($stats as [$label,$val,$icon,$bg,$color]): ?>
      <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
          <div class="stat-icon" style="background:<?= $bg ?>"><i class="bi <?= $icon ?>" style="color:<?= $color ?>"></i></div>
          <div class="stat-label"><?= $label ?></div>
          <div class="stat-value"><?= $val ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="row g-4">
      <!-- Revenue chart -->
      <div class="col-lg-6">
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:1rem;padding:1.5rem;height:100%">
          <p class="section-eyebrow" style="margin-bottom:.2rem">Revenue</p>
          <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1.25rem">Top Concerts</h5>
          <?php if(!$topConcerts): ?>
            <p style="color:var(--muted)">No data yet.</p>
          <?php else: ?>
            <?php foreach($topConcerts as $tc): ?>
            <div style="margin-bottom:1.1rem">
              <div style="display:flex;justify-content:space-between;margin-bottom:.3rem">
                <span style="font-size:.85rem;font-weight:500"><?= htmlspecialchars($tc['title']) ?></span>
                <span style="font-size:.82rem;color:var(--gold);font-weight:600">MYR <?= number_format($tc['revenue'],0) ?></span>
              </div>
              <div class="progress-cg"><div class="progress-cg-bar" style="width:<?= min(100,($tc['revenue']/max(1,$totalRevenue))*100) ?>%"></div></div>
              <p style="font-size:.74rem;color:var(--muted);margin-top:.2rem"><?= $tc['sales'] ?> booking(s)</p>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <!-- Recent bookings -->
      <div class="col-lg-6">
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:1rem;overflow:hidden;height:100%">
          <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
            <div>
              <p class="section-eyebrow" style="margin-bottom:.1rem">Latest</p>
              <h5 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Recent Bookings</h5>
            </div>
            <a href="/concertgo/admin/bookings.php" class="btn-outline-cg" style="font-size:.8rem;padding:.4rem .9rem">View All</a>
          </div>
          <table class="admin-table">
            <thead><tr><th>#</th><th>Customer</th><th>Concert</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach($recent as $r): ?>
              <tr>
                <td style="color:var(--muted)"><?= $r['booking_id'] ?></td>
                <td><?= htmlspecialchars($r['full_name']) ?></td>
                <td style="color:var(--muted)"><?= htmlspecialchars(mb_strimwidth($r['title'],0,18,'…')) ?></td>
                <td style="color:var(--gold);font-weight:600">MYR <?= number_format($r['total_price'],2) ?></td>
                <td><?php if($r['booking_status']==='confirmed'): ?><span class="badge-confirmed-cg">Confirmed</span><?php else: ?><span class="badge-cancelled-cg">Cancelled</span><?php endif; ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if(!$recent): ?><tr><td colspan="5" style="text-align:center;color:var(--muted);padding:2rem">No bookings yet.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
