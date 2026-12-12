<?php
require_once __DIR__ . '/../config/koneksi.php';
if (empty($_SESSION['uid'])) { header('Location: ' . ($base ?? '') . 'login.php'); exit; }
