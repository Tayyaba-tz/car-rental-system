<?php require_once __DIR__ . '/includes/auth.php'; $title = 'Car Rental System'; require __DIR__ . '/includes/header.php'; ?>
<main class="container py-5">
  <div class="text-center py-5">
    <h1 class="display-5 fw-bold">Rent a car with a clear deposit</h1>
    <p class="lead text-secondary">Every rental has its deposit and damage checklist on record.</p>
    <a class="btn btn-primary btn-lg" href="login.php">Admin login</a>
  </div>
  <h2 class="h3 mb-3">Our cars</h2>
  <div class="row g-4 mb-5">
    <?php foreach (db()->query('SELECT * FROM cars ORDER BY id') as $c): ?>
      <div class="col-sm-6 col-lg-3"><div class="card h-100 shadow-sm">
        <div class="ratio ratio-4x3"><img src="images/<?= e($c['image']) ?>" class="card-img-top object-fit-cover" alt="<?= e($c['name']) ?>"></div>
        <div class="card-body"><h3 class="h5"><?= e($c['name']) ?></h3><p class="mb-0 text-secondary">Rs <?= number_format($c['daily_rate']) ?> per day</p></div>
      </div></div>
    <?php endforeach ?>
  </div>
  <div class="row g-4">
    <?php foreach (['Deposit tracking' => 'See what is held, refunded or deducted.',
      'Damage checklists' => 'Record scratches, dents, glass, tyres and more.',
      'Protected access' => 'Only signed-in administrators can view or change rentals.'] as $h => $p): ?>
      <div class="col-md-4"><div class="card h-100 shadow-sm border-0"><div class="card-body"><h2 class="h5"><?= $h ?></h2><p class="mb-0 text-secondary"><?= $p ?></p></div></div></div>
    <?php endforeach ?>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
