<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<div class="admin-sidebar">
  <div class="admin-sidebar-logo">Admin Panel</div>
  <nav>
    <a class="admin-nav-link <?= $currentPage==='dashboard.php'?'active':'' ?>" href="/concertgo/admin/dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <a class="admin-nav-link <?= in_array($currentPage,['concerts.php','concert_form.php'])?'active':'' ?>" href="/concertgo/admin/concerts.php"><i class="bi bi-calendar-event"></i>Concerts</a>
    <a class="admin-nav-link <?= in_array($currentPage,['categories.php','category_form.php'])?'active':'' ?>" href="/concertgo/admin/categories.php"><i class="bi bi-tags"></i>Ticket Zones</a>
    <a class="admin-nav-link <?= $currentPage==='bookings.php'?'active':'' ?>" href="/concertgo/admin/bookings.php"><i class="bi bi-ticket-perforated"></i>All Bookings</a>
    <hr class="admin-nav-divider">
    <a class="admin-nav-link" href="/concertgo/logout.php"><i class="bi bi-box-arrow-left"></i>Logout</a>
  </nav>
</div>
