<?php
require 'config/koneksi.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_token();
  $u = q('SELECT * FROM users WHERE username=?', [$_POST['username'] ?? ''])->fetch_assoc();
  if ($u && password_verify($_POST['password'] ?? '', $u['password'])) { session_regenerate_id(true); $_SESSION['uid'] = $u['id']; header('Location: index.php'); exit; }
  $err = 'Username atau password salah';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login</title><link rel="stylesheet" href="css/style.css"></head>
<body class="login"><form method="post" class="kartu"><?= csrf() ?><h1>👟 Toko Sepatu</h1>
<?php if ($err) echo "<p class=\"err\">$err</p>"; ?>
<label>Username <input name="username" required></label><label>Password <input type="password" name="password" required></label>
<button>Masuk</button></form></body></html>
