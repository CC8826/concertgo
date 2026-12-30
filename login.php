<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
if (isLoggedIn()) { header('Location: /concertgo/index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
    if (!$email || !$password) { $error = 'Please enter both email and password.'; }
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?"); $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id']; $_SESSION['full_name'] = $user['full_name']; $_SESSION['role'] = $user['role'];
            setFlash('success', 'Welcome back, '.$user['full_name'].'!');
            header('Location: '.($user['role']==='admin' ? '/concertgo/admin/dashboard.php' : '/concertgo/index.php')); exit;
        } else { $error = 'Invalid email or password.'; }
    }
}
$pageTitle = 'Login — ConcertGo';
require_once 'includes/header.php';
?>
<div class="container" style="padding-top:1.75rem;position:relative;z-index:1">
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-header">
      <div style="font-size:2rem;margin-bottom:.5rem"><i class="bi bi-music-note-beamed" style="color:var(--violet2)"></i></div>
      <h4>Welcome Back</h4>
      <p>Sign in to your ConcertGo account</p>
    </div>
    <div class="auth-body">
      <?php if ($error): ?><div class="alert-cg-error"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <div class="demo-box">
        <strong style="color:var(--violet2)">Demo accounts</strong><br>
        Admin: <code>admin@concertgo.my</code> / <code>password</code><br>
        Customer: <code>raiyan@example.com</code> / <code>password</code>
      </div>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div style="margin-bottom:1rem">
          <label class="form-label-cg">Email Address</label>
          <input type="email" name="email" class="form-control-cg" required autofocus placeholder="you@example.com">
        </div>
        <div style="margin-bottom:1.5rem">
          <label class="form-label-cg">Password</label>
          <input type="password" name="password" class="form-control-cg" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-primary-cg" style="width:100%;text-align:center;padding:.8rem">Sign In</button>
      </form>
      <p style="text-align:center;margin-top:1.25rem;font-size:.85rem;color:var(--muted)">
        No account? <a href="/concertgo/register.php" class="auth-link">Create one</a>
      </p>
    </div>
  </div>
</div>
</div><!-- /.container -->
<?php require_once 'includes/footer.php'; ?>
