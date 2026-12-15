<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$input = strtoupper(trim((string)($_POST['captcha'] ?? ''))); $stored = (string)($_SESSION['captcha'] ?? ''); unset($_SESSION['captcha']);
$captchaOk = $stored !== '' && hash_equals($stored, $input);
$login = (string)($_POST['login'] ?? ''); $password = (string)($_POST['password'] ?? '');
// Учебная заглушка вместо БД: не использовать в production.
$credentialsOk = hash_equals('student', $login) && hash_equals('12345', $password);
header('Location: index.php?auth=' . ($captchaOk && $credentialsOk ? 'ok' : 'error')); exit;
