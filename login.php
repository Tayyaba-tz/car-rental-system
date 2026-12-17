<?php
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['username'] ?? '');
  $s = db()->prepare('SELECT id, password FROM admins WHERE username=? OR email=? LIMIT 1');
  $s->execute([$user, $user]);
  $admin = $s->fetch();
  if (csrf_ok() && $admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    header('Location: dashboard.php'); exit;
  }
  $error = 'Invalid username or password.';
}
$title = 'Admin login'; require __DIR__ . '/includes/header.php';
?>
<main class="container py-5"><div class="row justify-content-center"><div class="col-sm-8 col-md-6 col-lg-4">
  <div class="card shadow-sm"><div class="card-body p-4">
    <h1 class="h4 mb-3">Admin login</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <label class="form-label" for="u">Username or email</label><input class="form-control mb-3" id="u" name="username" required>
      <label class="form-label" for="p">Password</label><input class="form-control mb-3" id="p" type="password" name="password" required>
      <button class="btn btn-primary w-100">Log in</button>
    </form>
  </div></div>
</div></div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
