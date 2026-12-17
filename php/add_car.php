<?php
require_once __DIR__ . "/auth.php";
require_api(true);
$values = [...array_values(car_input()), ...image_input(true)];
run('INSERT INTO cars (' . implode(',', FIELDS) . ',image,image_type) VALUES (' . implode(',', array_fill(0, 12, '?')) . ')', $values);
json_out(['message' => 'Car added.']);
