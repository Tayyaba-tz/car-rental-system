<?php
require_once __DIR__ . "/../includes/auth.php";
require_post_api();
$d = rental_input();
save_rental('UPDATE rentals SET ' . implode('=?,', FIELDS) . '=?, updated_at=CURRENT_TIMESTAMP WHERE id=?', [...array_values($d), (int) ($_POST['id'] ?? 0)]);
json_out(['message' => 'Rental updated.']);
