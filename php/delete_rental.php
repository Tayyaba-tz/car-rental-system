<?php
require_once __DIR__ . "/auth.php";
require_post_api();
save_rental('DELETE FROM rentals WHERE id=?', [(int) ($_POST['id'] ?? 0)]);
json_out(['message' => 'Rental deleted.']);
