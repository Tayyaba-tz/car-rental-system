<?php
require_once __DIR__ . '/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) set_auth('', 1);
header('Location: login.php');
