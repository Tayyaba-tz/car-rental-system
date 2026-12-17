<?php
require_once __DIR__ . '/database.php';
function secret() {
  $k = getenv('APP_SECRET');
  if (!$k || strlen($k) < 32) { http_response_code(500); exit('Set APP_SECRET (32+ characters).'); }
  return $k;
}
function sign($v) { return hash_hmac('sha256', $v, secret()); }
function set_auth($value, $expires) {
  setcookie('auth', $value, ['expires' => $expires, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
}
function session_admin() {   // cookie: id.expiry.signature
  $p = explode('.', $_COOKIE['auth'] ?? '');
  if (count($p) !== 3 || !hash_equals(sign("$p[0].$p[1]"), $p[2]) || (int) $p[1] < time()) return 0;
  return (int) $p[0];
}
function csrf() { return sign('csrf' . ($_COOKIE['auth'] ?? '')); }
function csrf_ok() { return hash_equals(csrf(), $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''); }
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES); }
function json_out($d, $code = 200) { http_response_code($code); header('Content-Type: application/json'); echo json_encode($d); exit; }
function require_api($post = false) {
  if (!session_admin()) json_out(['message' => 'Please log in again.'], 401);
  if ($post && ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok())) json_out(['message' => 'Invalid request. Reload the page.'], 403);
}
const FIELDS = ['car_name','registration_no','category','model_year','transmission','seats','daily_rate','deposit','status','damages'];
const LABELS = ['Car name','Registration no','Category','Model year','Transmission','Seats','Daily rate (Rs)','Deposit (Rs)','Status','Damage checklist'];
const SELECTS = ['category' => ['Hatchback','Sedan','SUV','Van'], 'transmission' => ['Manual','Automatic'],
  'status' => ['Available','Rented - deposit held','Under maintenance']];
const DAMAGES = ['Scratches','Dents','Glass','Tyres','Interior','Lights'];
const LIST_SQL = 'SELECT id, car_name, registration_no, category, model_year, transmission, seats, daily_rate, deposit, status, damages, updated_at FROM cars';
function bad($m) { json_out(['message' => $m], 422); }
function car_input() {
  $d = [];
  foreach (FIELDS as $f) if ($f !== 'damages') {
    $v = $_POST[$f] ?? '';
    if (!is_string($v) || ($v = trim($v)) === '' || mb_strlen($v) > 100) bad('Check the field: ' . str_replace('_', ' ', $f));
    $d[$f] = $v;
  }
  $d['damages'] = implode(', ', array_intersect(DAMAGES, (array) ($_POST['damages'] ?? []))) ?: 'None';
  if (!preg_match('/^[A-Za-z0-9 -]{3,20}$/', $d['registration_no'])) bad('Registration no: 3-20 letters, numbers, spaces or hyphens.');
  foreach (['model_year' => [1990, date('Y') + 1], 'seats' => [2, 15], 'daily_rate' => [1, 9999999], 'deposit' => [0, 9999999]] as $f => [$min, $max])
    if (!ctype_digit($d[$f]) || $d[$f] < $min || $d[$f] > $max) bad('Check the number: ' . str_replace('_', ' ', $f));
  foreach (SELECTS as $f => $options) if (!in_array($d[$f], $options, true)) bad("Select a valid $f.");
  return array_merge(array_flip(FIELDS), $d);
}
function image_input($required) {   // [base64, mime] or null
  $f = $_FILES['image'] ?? null;
  if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) { if ($required) bad('Choose an image.'); return null; }
  if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 500 * 1024) bad('Image must be under 500 KB.');
  $bytes = file_get_contents($f['tmp_name']);
  $info = getimagesizefromstring($bytes);
  if (!$info || !in_array($info['mime'], ['image/jpeg','image/png','image/webp'], true)) bad('Use a JPG, PNG or WebP image.');
  return [base64_encode($bytes), $info['mime']];
}
function run($sql, $params = []) {
  try { $s = db()->prepare($sql); $s->execute($params); return $s; }
  catch (PDOException $e) {
    if (str_starts_with((string) $e->getCode(), '23')) json_out(['message' => 'That registration number already exists.'], 409);
    error_log($e->getMessage()); json_out(['message' => 'Database error.'], 500);
  }
}
