<?php
// Vercel entry point: only the files listed here are reachable.
$routes = ['', 'index.php', 'login.php', 'dashboard.php', 'logout.php',
  'api/fetch_rentals.php', 'api/get_rental.php', 'api/add_rental.php',
  'api/update_rental.php', 'api/delete_rental.php'];
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (!in_array($path, $routes, true)) { http_response_code(404); exit('Page not found'); }
require __DIR__ . '/../' . ($path ?: 'index.php');
