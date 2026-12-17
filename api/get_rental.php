<?php
require_once __DIR__ . "/../includes/auth.php";
require_admin(true);
$s = db()->prepare('SELECT * FROM rentals WHERE id=?');
$s->execute([(int) ($_GET['id'] ?? 0)]);
$row = $s->fetch();
$row ? json_out($row) : json_out(['message' => 'Rental not found.'], 404);
