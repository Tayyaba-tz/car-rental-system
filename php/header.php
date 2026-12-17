<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.html">Car Rental System</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end" id="nav">
      <?php if (!empty($_SESSION['admin_id'])): ?>
        <a class="nav-link text-white me-md-3 py-2" href="dashboard.php">Dashboard</a>
        <a class="nav-link text-white me-md-3 py-2" href="dashboard.php#rentals">Manage Rentals</a>
        <form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><button class="btn btn-light btn-sm">Logout</button></form>
      <?php else: ?>
        <a class="btn btn-light" href="login.php">Login</a>
      <?php endif ?>
    </div>
  </div>
</nav>
