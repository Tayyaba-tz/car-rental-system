<?php
require_once __DIR__ . "/auth.php";
require_api(true);
$values = array_values(car_input());
$sql = 'UPDATE cars SET ' . implode('=?,', FIELDS) . '=?, updated_at=CURRENT_TIMESTAMP';
if ($img = image_input(false)) { $sql .= ', image=?, image_type=?'; $values = [...$values, ...$img]; }
$values[] = (int) ($_POST['id'] ?? 0);
run("$sql WHERE id=?", $values);
json_out(['message' => 'Car updated.']);
