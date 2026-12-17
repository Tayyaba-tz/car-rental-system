<?php
require_once __DIR__ . '/auth.php';
if (session_admin()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $s = db()->prepare('SELECT id, password FROM admins WHERE username=?');
  $s->execute([trim($_POST['username'] ?? '')]);
  $a = $s->fetch();
  if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
    $exp = time() + 7200;
    set_auth("$a[id].$exp." . sign("$a[id].$exp"), $exp);
    header('Location: dashboard.php'); exit;
  }
  $error = 'Invalid username or password.';
}
$title = 'Admin login'; require __DIR__ . '/header.php';
?>
<main class="container py-5"><div class="row justify-content-center"><div class="col-sm-8 col-md-5 col-lg-4"><div class="card shadow border-0"><div class="card-header bg-black text-warning py-3"><h1 class="h5 mb-0">Admin login</h1></div><div class="card-body p-4">
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>
  <form method="post">
    <label class="form-label" for="u">Username</label><input class="form-control mb-3" id="u" name="username" required>
    <label class="form-label" for="p">Password</label><input class="form-control mb-3" id="p" type="password" name="password" required>
    <button class="btn btn-primary w-100">Log in</button>
  </form>
</div></div></div></div></main>
</body></html>