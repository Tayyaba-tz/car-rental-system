<?php
require_once __DIR__ . '/../config/database.php';

// Sessions live in MySQL because serverless instances do not share files.
class DbSession implements SessionHandlerInterface {
  public function open($p, $n): bool { return true; }
  public function close(): bool { return true; }
  public function read($id): string {
    $s = db()->prepare('SELECT data FROM sessions WHERE id=? AND expires > ?');
    $s->execute([$id, time()]);
    return (string) $s->fetchColumn();
  }
  public function write($id, $data): bool {
    $this->destroy($id);
    return db()->prepare('INSERT INTO sessions (id,data,expires) VALUES (?,?,?)')->execute([$id, $data, time() + 7200]);
  }
  public function destroy($id): bool { return db()->prepare('DELETE FROM sessions WHERE id=?')->execute([$id]); }
  public function gc($max): int|false {
    $s = db()->prepare('DELETE FROM sessions WHERE expires < ?'); $s->execute([time()]); return $s->rowCount();
  }
}
session_set_save_handler(new DbSession(), true);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
  'secure' => ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES); }
function csrf_ok() { return hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''); }
function json_out($data, $code = 200) { http_response_code($code); header('Content-Type: application/json'); echo json_encode($data); exit; }
function require_admin($api = false) {
  if (!empty($_SESSION['admin_id'])) return;
  if ($api) json_out(['message' => 'Please log in again.'], 401);
  header('Location: login.php'); exit;
}
function require_post_api() {
  require_admin(true);
  if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) json_out(['message' => 'Invalid request. Reload the page.'], 403);
}
const FIELDS = ['rental_code','car_id','customer_name','phone','email','start_date','return_date','daily_rate','deposit','deposit_status','deduction','rental_status','damages','notes'];
const DAMAGES = ['Scratches','Dents','Glass','Tyres','Interior','Lights'];
const DEPOSIT_STATUS = ['Held','Refunded','Partly refunded','Forfeited'];
const RENTAL_STATUS = ['Booked','Out','Returned'];
function bad($m) { json_out(['message' => $m], 422); }
function rental_input() {
  $d = [];
  foreach (FIELDS as $f) if ($f !== 'damages') $d[$f] = trim((string) ($_POST[$f] ?? ''));
  foreach ($d as $f => $v) if (($v === '' && $f !== 'notes') || mb_strlen($v) > 255) bad("Check the field: $f");
  $d['damages'] = implode(', ', array_intersect(DAMAGES, (array) ($_POST['damages'] ?? []))) ?: 'None';
  if (!preg_match('/^[A-Za-z0-9-]{3,20}$/', $d['rental_code'])) bad('Rental code: 3-20 letters, numbers or hyphens.');
  if (mb_strlen($d['customer_name']) > 100 || mb_strlen($d['email']) > 100) bad('Name or email is too long.');
  if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) bad('Invalid email.');
  if (!preg_match('/^\+?[0-9 -]{7,20}$/', $d['phone'])) bad('Invalid phone number.');
  foreach (['start_date', 'return_date'] as $f) {
    $t = DateTime::createFromFormat('Y-m-d', $d[$f]);
    if (!$t || $t->format('Y-m-d') !== $d[$f]) bad('Invalid date.');
  }
  if ($d['return_date'] < $d['start_date']) bad('Return date cannot be before the start date.');
  foreach (['daily_rate', 'deposit', 'deduction'] as $f) if (!preg_match('/^\d{1,7}$/', $d[$f])) bad('Amounts must be whole rupees.');
  if ((int) $d['deduction'] > (int) $d['deposit']) bad('Deduction cannot exceed the deposit.');
  if (!in_array($d['deposit_status'], DEPOSIT_STATUS, true) || !in_array($d['rental_status'], RENTAL_STATUS, true)) bad('Select a valid status.');
  $s = db()->prepare('SELECT COUNT(*) FROM cars WHERE id=?'); $s->execute([(int) $d['car_id']]);
  if (!$s->fetchColumn()) bad('Select a car.');
  return array_merge(array_flip(FIELDS), $d);
}
function save_rental($sql, $params) {
  try { db()->prepare($sql)->execute($params); }
  catch (PDOException $e) {
    if (str_starts_with((string) $e->getCode(), '23')) json_out(['message' => 'That rental code already exists.'], 409);
    error_log($e->getMessage()); json_out(['message' => 'Database error.'], 500);
  }
}
