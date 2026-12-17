<?php
// Vercel entry point: only the files listed here are reachable.
$routes = ['login.php', 'dashboard.php', 'logout.php', 'fetch_cars.php', 'get_car.php', 'image.php', 'cars.php',
  'add_car.php', 'update_car.php', 'delete_car.php'];
$file = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (!in_array($file, $routes, true)) { http_response_code(404); exit('Page not found'); }
require __DIR__ . '/' . $file;
