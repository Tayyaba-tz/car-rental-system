<?php
// Command line only: prints the SQL that creates an admin.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$u = trim(readline('Username: ')); $p = readline('Password (8+ characters): ');
if (!preg_match('/^\w{3,30}$/', $u) || strlen($p) < 8) exit("Invalid username or password.\n");
echo "\nINSERT INTO admins (username, password) VALUES ('$u', '" . password_hash($p, PASSWORD_BCRYPT) . "');\n";
