<?php
require_once __DIR__ . "/auth.php";
$r = run('SELECT image, image_type FROM cars WHERE id=?', [(int) ($_GET['id'] ?? 0)])->fetch();
if (!$r) { http_response_code(404); exit; }
header('Content-Type: ' . $r['image_type']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=3600');
echo base64_decode($r['image']);
