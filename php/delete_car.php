<?php
require_once __DIR__ . "/auth.php";
require_api(true);
run('DELETE FROM cars WHERE id=?', [(int) ($_POST['id'] ?? 0)]);
json_out(['message' => 'Car deleted.']);
