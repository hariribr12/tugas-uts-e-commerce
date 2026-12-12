<?php
$base = '../'; require __DIR__ . '/auth.php'; require __DIR__ . '/modul.php';
[$label, $tabel, $kolom] = $M[$mod];
$id = (int)($_GET['id'] ?? 0);
$r = $id ? q("SELECT * FROM $tabel WHERE id=?", [$id])->fetch_assoc() : [];
if ($id && !$r) exit('Data tidak ditemukan');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_token(); $data = [];
  foreach ($kolom as $k => [$nama, $tipe]) {
    if ($tipe === 'file') {
      $g = $_FILES[$k] ?? null;
      if (!$g || $g['error'] === UPLOAD_ERR_NO_FILE) continue;
      $info = $g['error'] === 0 ? @getimagesize($g['tmp_name']) : false;
      $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
      if (!$ext || $g['size'] > 2000000) { $err = 'Gambar harus JPG/PNG/WEBP, maksimal 2 MB'; continue; }
      $file = bin2hex(random_bytes(8)) . ".$ext";
      if (move_uploaded_file($g['tmp_name'], __DIR__ . "/../uploads/produk/$file")) $data[$k] = $file;
      continue;
    }
    $v = trim($_POST[$k] ?? '');
    if ($tipe === 'password') {
      if ($v !== '') $data[$k] = password_hash($v, PASSWORD_DEFAULT); elseif (!$id) $err = 'Password wajib diisi';
      continue;
    }
    if ($v === '') $err = "$nama wajib diisi";
    elseif ($tipe === 'number' && !ctype_digit($v)) $err = "$nama harus angka bulat";
    $data[$k] = $v; $r[$k] = $v;
  }
  if (!$err) try {
    $k = array_keys($data);
    if ($id) q("UPDATE $tabel SET " . implode('=?,', $k) . "=? WHERE id=?", [...array_values($data), $id]);
    else q("INSERT INTO $tabel (" . implode(',', $k) . ") VALUES (" . implode(',', array_fill(0, count($k), '?')) . ")", array_values($data));
    header('Location: index.php'); exit;
  } catch (mysqli_sql_exception $x) { $err = 'Gagal menyimpan (mungkin username sudah dipakai).'; }
}
$judul = ($id ? 'Edit ' : 'Tambah ') . $label;
require __DIR__ . '/header.php';
if ($err) echo '<p class="err">' . e($err) . '</p>';
?>
<form method="post" enctype="multipart/form-data" class="kartu"><?= csrf() ?>
<?php foreach ($kolom as $k => $f): [$nama, $tipe] = $f; ?>
<label><?= $nama ?>
<?php if ($tipe === 'rel'): ?><select name="<?= $k ?>" required><option value="">-- pilih --</option>
<?php foreach (q("SELECT id,nama FROM {$f[2]}") as $x): ?><option value="<?= $x['id'] ?>" <?= ($r[$k] ?? '') == $x['id'] ? 'selected' : '' ?>><?= e($x['nama']) ?></option><?php endforeach; ?></select>
<?php else: ?><input type="<?= $tipe ?>" name="<?= $k ?>" value="<?= in_array($tipe, ['password','file']) ? '' : e($r[$k] ?? '') ?>">
<?php endif; ?></label>
<?php endforeach; ?>
<button>Simpan</button> <a href="index.php">Batal</a></form>
<?php require __DIR__ . '/footer.php';
