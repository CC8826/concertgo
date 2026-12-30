<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$flashSuccess = getFlash('success');
$flashError   = getFlash('error');
$isLogged = isLoggedIn();
$isAdm    = isAdmin();
$userName = $_SESSION['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'ConcertGo') ?></title>
  <link href="/concertgo/assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="/concertgo/assets/css/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="/concertgo/assets/css/style.css" rel="stylesheet">
  <style>
    #cg-nav {
      position:sticky; top:0; z-index:9999;
      background:rgba(10,10,15,0.93);
      border-bottom:1px solid rgba(255,255,255,0.07);
      backdrop-filter:blur(20px);
    }
    .cg-nav-inner {
      max-width:1200px; margin:0 auto;
      padding:.8rem 1.5rem;
      display:flex; align-items:center; justify-content:space-between; gap:1rem;
    }
    .cg-brand { font-family:'Syne',sans-serif;font-size:1.35rem;font-weight:800;color:#fff;text-decoration:none;letter-spacing:-.5px;white-space:nowrap; }
    .cg-brand span { color:#9D5FF5; }
    .cg-links { display:flex;align-items:center;gap:.2rem;flex-wrap:nowrap; }
    .cg-links a { color:rgba(255,255,255,.65);text-decoration:none;font-size:.875rem;font-weight:500;padding:.35rem .7rem;border-radius:8px;white-space:nowrap;transition:color .2s; }
    .cg-links a:hover { color:#fff; }
    .cg-username { color:#F59E0B;font-size:.85rem;font-weight:600;padding:.35rem .6rem;white-space:nowrap; }
    .cg-btn-outline { border:1px solid rgba(255,255,255,.18);color:#fff;border-radius:8px;padding:.35rem .9rem;font-size:.84rem;text-decoration:none;white-space:nowrap;transition:all .2s; }
    .cg-btn-outline:hover { border-color:#9D5FF5;color:#9D5FF5; }
    .cg-btn-grad { background:linear-gradient(135deg,#7C3AED,#EC4899);color:#fff;border-radius:8px;padding:.38rem 1rem;font-size:.84rem;font-weight:600;text-decoration:none;white-space:nowrap;transition:opacity .2s; }
    .cg-btn-grad:hover { opacity:.85;color:#fff; }
    .cg-btn-logout { border:1px solid rgba(236,72,153,.4);color:#EC4899;border-radius:8px;padding:.35rem .9rem;font-size:.82rem;text-decoration:none;white-space:nowrap;transition:background .2s; }
    .cg-btn-logout:hover { background:rgba(236,72,153,.1);color:#EC4899; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav id="cg-nav">
  <div class="cg-nav-inner">
    <a class="cg-brand" href="/concertgo/index.php"><i class="bi bi-music-note-beamed"></i> Concert<span>Go</span></a>
    <div class="cg-links">
      <?php if ($isLogged): ?>
        <?php if ($isAdm): ?>
          <a href="/concertgo/admin/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
          <a href="/concertgo/admin/concerts.php"><i class="bi bi-calendar-event me-1"></i>Concerts</a>
          <a href="/concertgo/admin/bookings.php"><i class="bi bi-ticket me-1"></i>Bookings</a>
        <?php else: ?>
          <a href="/concertgo/index.php"><i class="bi bi-house me-1"></i>Home</a>
          <a href="/concertgo/my_bookings.php"><i class="bi bi-ticket me-1"></i>My Bookings</a>
        <?php endif; ?>
        <span class="cg-username"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($userName) ?></span>
        <a href="/concertgo/logout.php" class="cg-btn-logout">Logout</a>
      <?php else: ?>
        <a href="/concertgo/index.php">Home</a>
        <a href="/concertgo/login.php" class="cg-btn-outline">Login</a>
        <a href="/concertgo/register.php" class="cg-btn-grad">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Flash messages inside a container -->
<?php if ($flashSuccess || $flashError): ?>
<div class="container" style="padding-top:1rem;position:relative;z-index:1">
  <?php if ($flashSuccess): ?>
    <div class="alert-cg-success"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flashSuccess) ?></div>
  <?php endif; ?>
  <?php if ($flashError): ?>
    <div class="alert-cg-error"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($flashError) ?></div>
  <?php endif; ?>
</div>
<?php endif; ?>
