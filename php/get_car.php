<?php
require_once __DIR__ . "/auth.php";
require_api();
$r = run(LIST_SQL . ' WHERE id=?', [(int) ($_GET['id'] ?? 0)])->fetch();
$r ? json_out($r) : json_out(['message' => 'Car not found.'], 404);
