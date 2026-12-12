<?php
$base = '../'; require __DIR__ . '/auth.php'; require __DIR__ . '/modul.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_token(); $id = (int)$_POST['id'];
  if ($mod === 'user' && $id === $_SESSION['uid']) $_SESSION['pesan'] = 'Akun yang sedang dipakai tidak bisa dihapus.';
  else try { q("DELETE FROM {$M[$mod][1]} WHERE id=?", [$id]); }
  catch (mysqli_sql_exception $x) { $_SESSION['pesan'] = 'Data masih dipakai, tidak bisa dihapus.'; }
}
header('Location: index.php');
