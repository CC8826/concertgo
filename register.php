<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
if (isLoggedIn()) { header('Location: /concertgo/index.php'); exit; }
$errors = []; $formData = ['full_name'=>'','email'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $fullName = trim($_POST['full_name']??''); $email = trim($_POST['email']??'');
    $password = $_POST['password']??''; $confirm = $_POST['confirm_password']??'';
    $formData = ['full_name'=>$fullName,'email'=>$email];
    if (!$fullName) $errors[]='Full name is required.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email address.';
    if (strlen($password)<6) $errors[]='Password must be at least 6 characters.';
    if ($password!==$confirm) $errors[]='Passwords do not match.';
    if (!$errors) {
        $stmt=$pdo->prepare("SELECT user_id FROM users WHERE email=?"); $stmt->execute([$email]);
        if ($stmt->fetch()) { $errors[]='This email is already registered.'; }
        else {
            $hash=password_hash($password,PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users (full_name,email,password,role) VALUES (?,?,?,'customer')")->execute([$fullName,$email,$hash]);
            setFlash('success','Account created! Please log in.'); header('Location: /concertgo/login.php'); exit;
        }
    }
}
$pageTitle = 'Register — ConcertGo';
require_once 'includes/header.php';
?>
<div class="container" style="padding-top:1.75rem;position:relative;z-index:1">
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-header">
      <div style="font-size:2rem;margin-bottom:.5rem"><i class="bi bi-person-plus" style="color:var(--violet2)"></i></div>
      <h4>Create Account</h4>
      <p>Join ConcertGo and book your first concert</p>
    </div>
    <div class="auth-body">
      <?php if ($errors): ?>
        <div class="alert-cg-error">
          <?php foreach($errors as $e): ?><div><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div style="margin-bottom:1rem">
          <label class="form-label-cg">Full Name</label>
          <input type="text" name="full_name" class="form-control-cg" required value="<?= htmlspecialchars($formData['full_name']) ?>" placeholder="Your full name">
        </div>
        <div style="margin-bottom:1rem">
          <label class="form-label-cg">Email Address</label>
          <input type="email" name="email" class="form-control-cg" required value="<?= htmlspecialchars($formData['email']) ?>" placeholder="you@example.com">
        </div>
        <div style="margin-bottom:1rem">
          <label class="form-label-cg">Password</label>
          <input type="password" name="password" class="form-control-cg" required minlength="6" placeholder="Min. 6 characters">
        </div>
        <div style="margin-bottom:1.5rem">
          <label class="form-label-cg">Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control-cg" required placeholder="Repeat password">
        </div>
        <button type="submit" class="btn-primary-cg" style="width:100%;text-align:center;padding:.8rem">Create Account</button>
      </form>
      <p style="text-align:center;margin-top:1.25rem;font-size:.85rem;color:var(--muted)">
        Already have an account? <a href="/concertgo/login.php" class="auth-link">Sign in</a>
      </p>
    </div>
  </div>
</div>
</div><!-- /.container -->
<?php require_once 'includes/footer.php'; ?>
