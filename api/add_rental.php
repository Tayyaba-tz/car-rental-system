<?php
require_once __DIR__ . "/../includes/auth.php";
require_post_api();
$d = rental_input();
save_rental('INSERT INTO rentals (' . implode(',', FIELDS) . ') VALUES (' . rtrim(str_repeat('?,', count(FIELDS)), ',') . ')', array_values($d));
json_out(['message' => 'Rental added.']);
