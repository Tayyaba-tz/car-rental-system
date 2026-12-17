<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<script>document.documentElement.dataset.bsTheme = localStorage.getItem('theme') || 'light'</script>
<link href="../lib/bootstrap.min.css" rel="stylesheet">
<link href="../lib/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-body-secondary">
<nav class="navbar navbar-dark bg-black border-bottom border-warning border-3 d-print-none"><div class="container-fluid">
  <a class="navbar-brand fw-bold text-warning" href="../index.html">Car Rental System</a>
  <div class="d-flex gap-2">
    <button class="btn btn-outline-warning btn-sm" id="theme">Dark mode</button>
    <?php if (session_admin()): ?><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="btn btn-warning btn-sm">Logout</button></form><?php endif ?>
  </div>
</div></nav>
<script>
document.getElementById('theme').onclick = () => {
  const h = document.documentElement, t = h.dataset.bsTheme === 'dark' ? 'light' : 'dark';
  h.dataset.bsTheme = t; localStorage.setItem('theme', t);
};
</script>