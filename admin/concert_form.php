<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$id=(int)($_GET['id']??0); $concert=null; $errors=[];
if($id){$q=$pdo->prepare("SELECT * FROM concerts WHERE concert_id=?");$q->execute([$id]);$concert=$q->fetch();if(!$concert){setFlash('error','Not found.');header('Location: /concertgo/admin/concerts.php');exit;}}
$form=$concert?:['title'=>'','artist'=>'','venue_name'=>'','venue_city'=>'','event_date'=>'','event_time'=>'','status'=>'upcoming','poster_img'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
    verifyCsrf();
    $f=['title'=>trim($_POST['title']??''),'artist'=>trim($_POST['artist']??''),'venue_name'=>trim($_POST['venue_name']??''),'venue_city'=>trim($_POST['venue_city']??''),'event_date'=>$_POST['event_date']??'','event_time'=>$_POST['event_time']??'','status'=>$_POST['status']??'upcoming'];
    if(!$f['title'])$errors[]='Title required.';if(!$f['artist'])$errors[]='Artist required.';if(!$f['venue_name'])$errors[]='Venue required.';if(!$f['venue_city'])$errors[]='City required.';if(!$f['event_date'])$errors[]='Date required.';if(!$f['event_time'])$errors[]='Time required.';
    $posterImg=$concert['poster_img']??'';
    if(!empty($_FILES['poster_img']['name'])){$ext=strtolower(pathinfo($_FILES['poster_img']['name'],PATHINFO_EXTENSION));if(!in_array($ext,['jpg','jpeg','png','gif','webp'])){$errors[]='Invalid image type.';}else{$newName='concert_'.time().'.'.$ext;move_uploaded_file($_FILES['poster_img']['tmp_name'],__DIR__.'/../uploads/'.$newName);$posterImg=$newName;}}
    if(!$errors){
        if($id){$pdo->prepare("UPDATE concerts SET title=?,artist=?,venue_name=?,venue_city=?,event_date=?,event_time=?,status=?,poster_img=? WHERE concert_id=?")->execute([$f['title'],$f['artist'],$f['venue_name'],$f['venue_city'],$f['event_date'],$f['event_time'],$f['status'],$posterImg,$id]);}
        else{$pdo->prepare("INSERT INTO concerts (title,artist,venue_name,venue_city,event_date,event_time,status,poster_img,created_by) VALUES (?,?,?,?,?,?,?,?,?)")->execute([$f['title'],$f['artist'],$f['venue_name'],$f['venue_city'],$f['event_date'],$f['event_time'],$f['status'],$posterImg,$_SESSION['user_id']]);}
        setFlash('success',$id?'Concert updated.':'Concert added.');header('Location: /concertgo/admin/concerts.php');exit;
    }
    $form=array_merge($form,$f);
}
$pageTitle=($id?'Edit':'Add').' Concert — ConcertGo Admin';
require_once '../includes/header.php';
?>
<div class="container-fluid" style="padding:1.5rem 1.5rem 0;position:relative;z-index:1">
<div class="admin-wrap">
  <?php require_once 'admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="breadcrumb-cg"><a href="/concertgo/admin/concerts.php">Concerts</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i><span><?= $id?'Edit Concert':'Add Concert' ?></span></div>
    <div style="margin-bottom:1.5rem"><p class="section-eyebrow">Concert</p><h2 class="page-title"><?= $id?'Edit Concert':'Add New Concert' ?></h2></div>
    <?php if($errors): ?><div class="alert-cg-error"><?php foreach($errors as $e): ?><div><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div><?php endif; ?>
    <div class="form-card">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label-cg">Concert Title *</label><input type="text" name="title" class="form-control-cg" required value="<?= htmlspecialchars($form['title']) ?>" placeholder="e.g. The Eras Tour Malaysia"></div>
          <div class="col-md-6"><label class="form-label-cg">Artist *</label><input type="text" name="artist" class="form-control-cg" required value="<?= htmlspecialchars($form['artist']) ?>" placeholder="e.g. Taylor Swift"></div>
          <div class="col-md-6"><label class="form-label-cg">Venue Name *</label><input type="text" name="venue_name" class="form-control-cg" required value="<?= htmlspecialchars($form['venue_name']) ?>" placeholder="e.g. Stadium Nasional Bukit Jalil"></div>
          <div class="col-md-6"><label class="form-label-cg">Venue City *</label><input type="text" name="venue_city" class="form-control-cg" required value="<?= htmlspecialchars($form['venue_city']) ?>" placeholder="e.g. Kuala Lumpur"></div>
          <div class="col-md-4"><label class="form-label-cg">Event Date *</label><input type="date" name="event_date" class="form-control-cg" required value="<?= htmlspecialchars($form['event_date']) ?>"></div>
          <div class="col-md-4"><label class="form-label-cg">Event Time *</label><input type="time" name="event_time" class="form-control-cg" required value="<?= htmlspecialchars($form['event_time']) ?>"></div>
          <div class="col-md-4"><label class="form-label-cg">Status</label><select name="status" class="form-select-cg"><?php foreach(['upcoming','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $form['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
          <div class="col-12"><label class="form-label-cg">Poster Image (optional)</label><input type="file" name="poster_img" class="form-control-cg" accept=".jpg,.jpeg,.png,.gif,.webp"><?php if(!empty($form['poster_img'])): ?><p style="font-size:.78rem;color:var(--muted);margin-top:.3rem">Current: <?= htmlspecialchars($form['poster_img']) ?></p><?php endif; ?></div>
          <div class="col-12" style="display:flex;gap:.75rem;margin-top:.5rem">
            <button type="submit" class="btn-primary-cg"><i class="bi bi-save me-1"></i><?= $id?'Save Changes':'Add Concert' ?></button>
            <a href="/concertgo/admin/concerts.php" class="btn-outline-cg">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
