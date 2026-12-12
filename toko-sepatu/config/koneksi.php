<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'tokosepatu');
$db->set_charset('utf8mb4');
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s->get_result(); }
function e($v) { return htmlspecialchars((string)$v); }
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function token() { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function csrf() { return '<input type="hidden" name="token" value="' . token() . '">'; }
function cek_token() { if (!hash_equals(token(), $_POST['token'] ?? '')) exit('Sesi tidak valid, muat ulang halaman.'); }
