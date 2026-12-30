<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$search = trim($_GET['q'] ?? '');
$sql = "SELECT c.*, u.full_name AS created_by_name FROM concerts c JOIN users u ON c.created_by = u.user_id WHERE c.status = 'upcoming'";
$params = [];
if ($search !== '') {
    $sql .= " AND (c.artist LIKE ? OR c.title LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%";
}
$sql .= " ORDER BY c.event_date ASC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$concerts = $stmt->fetchAll();

$gradients = [
  ['#3b0764','#7c3aed','#ec4899'],
  ['#831843','#ec4899','#f97316'],
  ['#1e3a5f','#1d4ed8','#06b6d4'],
  ['#064e3b','#047857','#34d399'],
  ['#78350f','#b45309','#fbbf24'],
  ['#4c0519','#be123c','#fb7185'],
];

$pageTitle = 'ConcertGo — Upcoming Concerts';
require_once 'includes/header.php';
?>

<style>
#bg-canvas { position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:0;pointer-events:none;display:block; }
.page-wrap { position:relative;z-index:1; }

/* Hero Carousel */
.hero-carousel {
  position:relative; height:520px; overflow:hidden; margin-bottom:2.5rem;
  border-bottom:1px solid rgba(255,255,255,.07);
}
.hero-slide { position:absolute;inset:0;display:flex;align-items:flex-end;opacity:0;transition:opacity .9s ease;pointer-events:none; }
.hero-slide.active { opacity:1;pointer-events:all; }
.hero-slide-bg { position:absolute;inset:0;display:flex;align-items:center;justify-content:center;overflow:hidden; }
.hero-slide-bg-gradient { position:absolute;inset:0; }
.hero-slide-orb1 { position:absolute;width:500px;height:500px;border-radius:50%;filter:blur(80px);opacity:.4;top:-100px;right:-80px; }
.hero-slide-orb2 { position:absolute;width:350px;height:350px;border-radius:50%;filter:blur(60px);opacity:.3;bottom:-80px;left:-60px; }
.hero-slide-artist-bg { position:absolute;right:0;top:0;bottom:0;width:55%;display:flex;align-items:center;justify-content:center;font-size:9rem;opacity:.07;font-weight:900;font-family:'Syne',sans-serif;letter-spacing:-4px;line-height:1;overflow:hidden;color:#fff;user-select:none; }
.hero-slide-overlay { position:absolute;inset:0;background:linear-gradient(90deg,rgba(10,10,15,.95) 35%,rgba(10,10,15,.3) 75%,transparent 100%); }
.hero-slide-content { position:relative;z-index:2;padding:2.5rem;max-width:560px; }
.hero-slide-eyebrow { font-size:.72rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#9D5FF5;margin-bottom:.6rem;display:flex;align-items:center;gap:.4rem; }
.hero-slide-eyebrow::before { content:'';display:inline-block;width:20px;height:2px;background:#9D5FF5;border-radius:2px; }
.hero-slide-title { font-family:'Syne',sans-serif;font-size:clamp(1.9rem,4vw,3rem);font-weight:800;line-height:1.1;letter-spacing:-1.5px;color:#fff;margin-bottom:.5rem; }
.hero-slide-artist { font-size:1rem;color:rgba(255,255,255,.6);margin-bottom:1rem;font-weight:500; }
.hero-slide-meta { display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1.5rem; }
.hero-slide-pill { background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:.3rem .8rem;font-size:.78rem;color:rgba(255,255,255,.7);display:flex;align-items:center;gap:.35rem; }
.hero-slide-pill i { color:#9D5FF5;font-size:.75rem; }
.hero-slide-btn { display:inline-flex;align-items:center;gap:.5rem;background:linear-gradient(135deg,#7C3AED,#EC4899);color:#fff;border:none;border-radius:10px;padding:.75rem 1.5rem;font-size:.9rem;font-weight:700;text-decoration:none;transition:opacity .2s,transform .2s;font-family:'Syne',sans-serif; }
.hero-slide-btn:hover { opacity:.88;transform:translateY(-2px);color:#fff; }
.carousel-dots { position:absolute;bottom:1.25rem;left:50%;transform:translateX(-50%);display:flex;gap:.4rem;z-index:10; }
.carousel-dot { width:6px;height:6px;border-radius:3px;background:rgba(255,255,255,.3);cursor:pointer;transition:all .3s;border:none;padding:0; }
.carousel-dot.active { width:22px;background:linear-gradient(90deg,#9D5FF5,#EC4899); }
.carousel-prev,.carousel-next { position:absolute;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;z-index:10;font-size:1rem; }
.carousel-prev { left:1.25rem; }
.carousel-next { right:1.25rem; }
.carousel-prev:hover,.carousel-next:hover { background:rgba(124,58,237,.3);border-color:#9D5FF5; }
.carousel-progress { position:absolute;bottom:0;left:0;height:2px;background:linear-gradient(90deg,#7C3AED,#EC4899);z-index:10; }

/* Concert Cards */
.concert-card { background:var(--surface);border:1px solid var(--border);border-radius:1rem;overflow:hidden;transition:transform .25s,border-color .25s,box-shadow .25s;display:flex;flex-direction:column;height:100%; }
.concert-card:hover { transform:translateY(-6px);border-color:rgba(124,58,237,.5);box-shadow:0 0 32px rgba(124,58,237,.3),0 16px 40px rgba(0,0,0,.4); }
.card-img-wrap { position:relative;height:190px;display:flex;align-items:center;justify-content:center;overflow:hidden; }
.card-img-wrap img { width:100%;height:100%;object-fit:cover; }
.card-img-overlay { position:absolute;inset:0;background:linear-gradient(to top,rgba(10,10,15,.9) 0%,transparent 60%); }
.concert-card-number { position:absolute;top:.75rem;left:.75rem;font-family:'Syne',sans-serif;font-size:.7rem;font-weight:700;color:rgba(255,255,255,.4);z-index:2; }
.card-body-inner { padding:1.25rem;flex:1;display:flex;flex-direction:column; }
.card-concert-title { font-family:'Syne',sans-serif;font-size:1.05rem;font-weight:700;color:#F8FAFC;margin-bottom:.25rem;line-height:1.3; }
.card-artist { color:#9D5FF5;font-size:.85rem;font-weight:500;margin-bottom:.75rem; }
.card-meta { color:rgba(248,250,252,.5);font-size:.8rem;line-height:2;margin-bottom:1rem; }
.card-meta i { color:#9D5FF5;width:14px;margin-right:4px; }
.badge-status { display:inline-block;font-size:.7rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:.25rem .65rem;border-radius:20px;margin-bottom:.75rem; }
.badge-upcoming { background:rgba(124,58,237,.2);color:#9D5FF5;border:1px solid rgba(124,58,237,.3); }
.badge-completed { background:rgba(255,255,255,.06);color:rgba(248,250,252,.5);border:1px solid rgba(255,255,255,.08); }
.badge-cancelled { background:rgba(236,72,153,.15);color:#EC4899;border:1px solid rgba(236,72,153,.3); }
.btn-view { display:block;text-align:center;background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.3);color:#9D5FF5;border-radius:8px;padding:.6rem;font-size:.875rem;font-weight:600;text-decoration:none;transition:all .2s;margin-top:auto; }
.btn-view:hover { background:linear-gradient(135deg,#7C3AED,#EC4899);border-color:transparent;color:#fff; }
</style>

<canvas id="bg-canvas"></canvas>

<div class="page-wrap">

<!-- CAROUSEL — full width, outside container -->
<?php if ($concerts): ?>
<div class="hero-carousel" id="heroCarousel">
  <?php foreach ($concerts as $i => $c):
    $g = $gradients[$i % count($gradients)];
  ?>
  <div class="hero-slide <?= $i===0?'active':'' ?>">
    <div class="hero-slide-bg">
      <div class="hero-slide-bg-gradient" style="background:linear-gradient(135deg,<?= $g[0] ?>,<?= $g[1] ?>,<?= $g[2] ?>)"></div>
      <div class="hero-slide-orb1" style="background:<?= $g[1] ?>"></div>
      <div class="hero-slide-orb2" style="background:<?= $g[2] ?>"></div>
      <div class="hero-slide-artist-bg"><?= strtoupper(htmlspecialchars($c['artist'])) ?></div>
      <div class="hero-slide-overlay"></div>
    </div>
    <div class="hero-slide-content" style="padding-left:max(2.5rem, calc((100vw - 1200px)/2 + 1.25rem))">
      <div class="hero-slide-eyebrow">Upcoming Concert</div>
      <h2 class="hero-slide-title"><?= htmlspecialchars($c['title']) ?></h2>
      <p class="hero-slide-artist"><i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($c['artist']) ?></p>
      <div class="hero-slide-meta">
        <span class="hero-slide-pill"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($c['venue_city']) ?></span>
        <span class="hero-slide-pill"><i class="bi bi-calendar3"></i><?= date('d M Y', strtotime($c['event_date'])) ?></span>
        <span class="hero-slide-pill"><i class="bi bi-clock-fill"></i><?= date('g:i A', strtotime($c['event_time'])) ?></span>
      </div>
      <a href="/concertgo/concert.php?id=<?= $c['concert_id'] ?>" class="hero-slide-btn">
        <i class="bi bi-ticket-perforated-fill"></i> Get Tickets
      </a>
    </div>
  </div>
  <?php endforeach; ?>
  <button class="carousel-prev" id="carPrev"><i class="bi bi-chevron-left"></i></button>
  <button class="carousel-next" id="carNext"><i class="bi bi-chevron-right"></i></button>
  <div class="carousel-dots" id="carDots">
    <?php foreach ($concerts as $i => $c): ?>
      <button class="carousel-dot <?= $i===0?'active':'' ?>" data-i="<?= $i ?>"></button>
    <?php endforeach; ?>
  </div>
  <div class="carousel-progress" id="carProgress" style="width:0%"></div>
</div>
<?php endif; ?>

<!-- GRID — back inside container -->
<div class="container" style="position:relative;z-index:1">

  <!-- Section header + search -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
      <p style="font-size:.75rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#9D5FF5;margin-bottom:.1rem">Live & Upcoming</p>
      <h2 style="font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:700;color:#F8FAFC;margin:0">
        All Concerts <span style="color:rgba(248,250,252,.4);font-size:.9rem;font-weight:400">(<?= count($concerts) ?>)</span>
      </h2>
    </div>
    <form method="get" style="display:flex;gap:.5rem">
      <input type="text" name="q" placeholder="Search artist or title..."
             value="<?= htmlspecialchars($search) ?>"
             style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:10px;color:#fff;padding:.55rem 1rem;font-size:.875rem;outline:none;min-width:220px">
      <button type="submit" style="background:linear-gradient(135deg,#7C3AED,#EC4899);color:#fff;border:none;border-radius:10px;padding:.55rem 1.1rem;font-size:.875rem;font-weight:600;cursor:pointer">
        <i class="bi bi-search"></i>
      </button>
      <?php if ($search): ?>
        <a href="/concertgo/index.php" style="background:transparent;border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.6);border-radius:10px;padding:.55rem .9rem;font-size:.875rem;text-decoration:none">✕</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Cards -->
  <?php if (!$concerts): ?>
    <div style="text-align:center;padding:4rem 1rem;color:rgba(255,255,255,.4)">
      <i class="bi bi-emoji-frown" style="font-size:3rem;display:block;margin-bottom:1rem"></i>
      <p>No concerts found.</p>
    </div>
  <?php else: ?>
  <div class="row g-3 mb-5">
    <?php foreach ($concerts as $i => $c):
      $g = $gradients[$i % count($gradients)];
    ?>
    <div class="col-sm-6 col-lg-4">
      <div class="concert-card">
        <div class="card-img-wrap" style="<?= !($c['poster_img'] && file_exists(__DIR__.'/uploads/'.$c['poster_img'])) ? "background:linear-gradient(135deg,{$g[0]},{$g[1]},{$g[2]})" : '' ?>">
          <span class="concert-card-number"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
          <?php if ($c['poster_img'] && file_exists(__DIR__.'/uploads/'.$c['poster_img'])): ?>
            <img src="/concertgo/uploads/<?= htmlspecialchars($c['poster_img']) ?>" alt="">
          <?php else: ?>
            <div style="text-align:center;position:relative;z-index:1">
              <div style="font-size:2.5rem;margin-bottom:.4rem">🎵</div>
              <div style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:rgba(255,255,255,.9)"><?= htmlspecialchars($c['artist']) ?></div>
            </div>
          <?php endif; ?>
          <div class="card-img-overlay"></div>
        </div>
        <div class="card-body-inner">
          <span class="badge-status badge-<?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span>
          <div class="card-concert-title"><?= htmlspecialchars($c['title']) ?></div>
          <div class="card-artist"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($c['artist']) ?></div>
          <div class="card-meta">
            <div><i class="bi bi-geo-alt"></i><?= htmlspecialchars($c['venue_name']) ?>, <?= htmlspecialchars($c['venue_city']) ?></div>
            <div><i class="bi bi-calendar3"></i><?= date('D, d M Y', strtotime($c['event_date'])) ?></div>
            <div><i class="bi bi-clock"></i><?= date('g:i A', strtotime($c['event_time'])) ?></div>
          </div>
          <a href="/concertgo/concert.php?id=<?= $c['concert_id'] ?>" class="btn-view">View Tickets <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div><!-- /.container -->
</div><!-- /.page-wrap -->

<script>
// Particle Background
(function() {
  const canvas = document.getElementById('bg-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let W = canvas.width = window.innerWidth;
  let H = canvas.height = window.innerHeight;
  const particles = Array.from({length:120}, () => ({
    x: Math.random()*W, y: Math.random()*H,
    r: Math.random()*1.4+.4,
    vx: (Math.random()-.5)*.3, vy: (Math.random()-.5)*.3,
    alpha: Math.random()*.5+.1,
    color: Math.random()>.5?'124,58,237':'236,72,153'
  }));
  window.addEventListener('resize', () => { W=canvas.width=window.innerWidth; H=canvas.height=window.innerHeight; });
  (function draw() {
    ctx.clearRect(0,0,W,H);
    ctx.strokeStyle='rgba(124,58,237,0.04)'; ctx.lineWidth=1;
    for(let x=0;x<W;x+=75){ctx.beginPath();ctx.moveTo(x,0);ctx.lineTo(x,H);ctx.stroke();}
    for(let y=0;y<H;y+=75){ctx.beginPath();ctx.moveTo(0,y);ctx.lineTo(W,y);ctx.stroke();}
    for(let i=0;i<particles.length;i++) for(let j=i+1;j<particles.length;j++){
      const dx=particles[i].x-particles[j].x, dy=particles[i].y-particles[j].y, d=Math.sqrt(dx*dx+dy*dy);
      if(d<110){ctx.beginPath();ctx.strokeStyle=`rgba(124,58,237,${.07*(1-d/110)})`;ctx.lineWidth=.5;ctx.moveTo(particles[i].x,particles[i].y);ctx.lineTo(particles[j].x,particles[j].y);ctx.stroke();}
    }
    particles.forEach(p=>{
      ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fillStyle=`rgba(${p.color},${p.alpha})`;ctx.fill();
      p.x+=p.vx;p.y+=p.vy;
      if(p.x<0)p.x=W;if(p.x>W)p.x=0;if(p.y<0)p.y=H;if(p.y>H)p.y=0;
    });
    requestAnimationFrame(draw);
  })();
})();

// Carousel
(function() {
  const slides=document.querySelectorAll('.hero-slide');
  const dots=document.querySelectorAll('.carousel-dot');
  const progress=document.getElementById('carProgress');
  if(!slides.length) return;
  let current=0;
  const DELAY=4500;
  function goTo(n) {
    slides[current].classList.remove('active'); dots[current].classList.remove('active');
    current=(n+slides.length)%slides.length;
    slides[current].classList.add('active'); dots[current].classList.add('active');
    if(progress){progress.style.transition='none';progress.style.width='0%';setTimeout(()=>{progress.style.transition=`width ${DELAY}ms linear`;progress.style.width='100%';},30);}
  }
  dots.forEach(d=>d.addEventListener('click',()=>{goTo(+d.dataset.i);clearInterval(timer);timer=setInterval(()=>goTo(current+1),DELAY);}));
  document.getElementById('carPrev')?.addEventListener('click',()=>{goTo(current-1);clearInterval(timer);timer=setInterval(()=>goTo(current+1),DELAY);});
  document.getElementById('carNext')?.addEventListener('click',()=>{goTo(current+1);clearInterval(timer);timer=setInterval(()=>goTo(current+1),DELAY);});
  if(progress){progress.style.transition=`width ${DELAY}ms linear`;progress.style.width='100%';}
  var timer=setInterval(()=>goTo(current+1),DELAY);
})();
</script>

<?php require_once 'includes/footer.php'; ?>
