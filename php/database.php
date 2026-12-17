<?php
function db(): PDO {
  static $pdo;
  if ($pdo) return $pdo;
  $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
  $url = getenv('DATABASE_URL') ?: getenv('POSTGRES_URL');
  error_log('DB branch: ' . ($url ? 'neon host=' . (parse_url($url, PHP_URL_HOST) ?: 'unparsable') : 'MySQL fallback (DATABASE_URL not set)'));
  try {
    if ($url) {   // Neon (PostgreSQL), used on Vercel
      $u = parse_url($url);
      $endpoint = str_replace('-pooler', '', explode('.', $u['host'])[0]);
      $dsn = sprintf("pgsql:host=%s;port=%d;dbname=%s;sslmode=require;connect_timeout=10;options='endpoint=%s'",
        $u['host'], $u['port'] ?? 5432, ltrim($u['path'], '/'), $endpoint);
      return $pdo = new PDO($dsn, urldecode($u['user']), urldecode($u['pass']), $opt);
    }
    // MySQL, used with XAMPP
    return $pdo = new PDO('mysql:host=' . (getenv('DB_HOST') ?: '127.0.0.1') . ';dbname=' . (getenv('DB_NAME') ?: 'car_rental') . ';charset=utf8mb4', getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '', $opt);
  } catch (PDOException $e) {
    error_log('DB connect error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
  }
}