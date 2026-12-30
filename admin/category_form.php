<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$id=(int)($_GET['id']??0);$concertId=(int)($_GET['concert_id']??0);$cat=null;$errors=[];
if($id){$q=$pdo->prepare("SELECT * FROM ticket_categories WHERE category_id=?");$q->execute([$id]);$cat=$q->fetch();if(!$cat){setFlash('error','Not found.');header('Location: /concertgo/admin/categories.php');exit;}$concertId=$cat['concert_id'];}
$form=$cat?:['concert_id'=>$concertId,'category_name'=>'','price'=>'','total_seats'=>'','available_seats'=>''];
$allConcerts=$pdo->query("SELECT concert_id,title FROM concerts ORDER BY event_date DESC")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
    verifyCsrf();
    $f=['concert_id'=>(int)($_POST['concert_id']??0),'category_name'=>trim($_POST['category_name']??''),'price'=>(float)($_POST['price']??0),'total_seats'=>(int)($_POST['total_seats']??0),'available_seats'=>(int)($_POST['available_seats']??0)];
    if(!$f['concert_id'])$errors[]='Select a concert.';if(!$f['category_name'])$errors[]='Zone name required.';if($f['price']<=0)$errors[]='Price must be > 0.';if($f['total_seats']<=0)$errors[]='Total seats must be > 0.';if($f['available_seats']<0)$errors[]='Available seats cannot be negative.';if($f['available_seats']>$f['total_seats'])$errors[]='Available cannot exceed total.';
    if(!$errors){
        if($id){$pdo->prepare("UPDATE ticket_categories SET concert_id=?,category_name=?,price=?,total_seats=?,available_seats=? WHERE category_id=?")->execute([$f['concert_id'],$f['category_name'],$f['price'],$f['total_seats'],$f['available_seats'],$id]);}
        else{$pdo->prepare("INSERT INTO ticket_categories (concert_id,category_name,price,total_seats,available_seats) VALUES (?,?,?,?,?)")->execute([$f['concert_id'],$f['category_name'],$f['price'],$f['total_seats'],$f['available_seats']]);}
        setFlash('success',$id?'Zone updated.':'Zone added.');header('Location: /concertgo/admin/categories.php?concert_id='.$f['concert_id']);exit;
    }
    $form=$f;
}
$pageTitle=($id?'Edit':'Add').' Zone — ConcertGo Admin';
require_once '../includes/header.php';
?>
<div class="container-fluid" style="padding:1.5rem 1.5rem 0;position:relative;z-index:1">
<div class="admin-wrap">
  <?php require_once 'admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="breadcrumb-cg"><a href="/concertgo/admin/categories.php">Ticket Zones</a><i class="bi bi-chevron-right" style="font-size:.7rem"></i><span><?= $id?'Edit Zone':'Add Zone' ?></span></div>
    <div style="margin-bottom:1.5rem"><p class="section-eyebrow">Ticket Zone</p><h2 class="page-title"><?= $id?'Edit Zone':'Add New Zone' ?></h2></div>
    <?php if($errors): ?><div class="alert-cg-error"><?php foreach($errors as $e): ?><div><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div><?php endif; ?>
    <div class="form-card">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="row g-3">
          <div class="col-12"><label class="form-label-cg">Concert *</label>
            <select name="concert_id" class="form-select-cg" required <?= $id?'disabled':'' ?>>
              <option value="">— Select Concert —</option>
              <?php foreach($allConcerts as $ac): ?><option value="<?= $ac['concert_id'] ?>" <?= (int)$form['concert_id']==$ac['concert_id']?'selected':'' ?>><?= htmlspecialchars($ac['title']) ?></option><?php endforeach; ?>
            </select>
            <?php if($id): ?><input type="hidden" name="concert_id" value="<?= $form['concert_id'] ?>"><?php endif; ?>
          </div>
          <div class="col-md-6"><label class="form-label-cg">Zone Name *</label><input type="text" name="category_name" class="form-control-cg" placeholder="e.g. VVIP, VIP, GA" required value="<?= htmlspecialchars($form['category_name']) ?>"></div>
          <div class="col-md-6"><label class="form-label-cg">Price (MYR) *</label><input type="number" name="price" class="form-control-cg" min="0.01" step="0.01" required value="<?= htmlspecialchars($form['price']) ?>"></div>
          <div class="col-md-6"><label class="form-label-cg">Total Seats *</label><input type="number" name="total_seats" class="form-control-cg" min="1" required value="<?= htmlspecialchars($form['total_seats']) ?>"></div>
          <div class="col-md-6"><label class="form-label-cg">Available Seats *</label><input type="number" name="available_seats" class="form-control-cg" min="0" required value="<?= htmlspecialchars($form['available_seats']) ?>"><p style="font-size:.75rem;color:var(--muted);margin-top:.3rem">Must not exceed total seats.</p></div>
          <div class="col-12" style="display:flex;gap:.75rem;margin-top:.5rem">
            <button type="submit" class="btn-primary-cg"><i class="bi bi-save me-1"></i><?= $id?'Save Changes':'Add Zone' ?></button>
            <a href="/concertgo/admin/categories.php" class="btn-outline-cg">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
