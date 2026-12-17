<?php
// Vercel entry point: only the files listed here are reachable.
$routes = ['login.php', 'dashboard.php', 'logout.php', 'fetch_rentals.php', 'get_rental.php',
  'add_rental.php', 'update_rental.php', 'delete_rental.php'];
$file = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (!in_array($file, $routes, true)) { http_response_code(404); exit('Page not found'); }
require __DIR__ . '/' . $file;
