<?php
require_once __DIR__ . '/includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
  $_SESSION = [];
  setcookie(session_name(), '', time() - 3600, '/');
  session_destroy();
}
header('Location: login.php');
