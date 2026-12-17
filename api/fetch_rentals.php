<?php
require_once __DIR__ . "/../includes/auth.php";
require_admin(true);
json_out(['data' => db()->query('SELECT r.*, c.name AS car_name FROM rentals r JOIN cars c ON c.id = r.car_id ORDER BY r.id DESC')->fetchAll()]);
