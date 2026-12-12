<?php
$base = '../'; require __DIR__ . '/auth.php'; require __DIR__ . '/modul.php';
[$judul, $tabel, $kolom] = $M[$mod]; unset($kolom['password']);
$rows = q("SELECT * FROM $tabel ORDER BY id DESC");
$rel = [];
foreach ($kolom as $k => $f) if ($f[1] === 'rel') foreach (q("SELECT id,nama FROM {$f[2]}") as $x) $rel[$k][$x['id']] = $x['nama'];
require __DIR__ . '/header.php';
if (!empty($_SESSION['pesan'])) { echo '<p class="err">' . e($_SESSION['pesan']) . '</p>'; unset($_SESSION['pesan']); }
?>
<p><a class="btn" href="tambah.php">+ Tambah</a> <input id="cari" placeholder="Cari..."></p>
<div class="scroll"><table><tr><?php foreach ($kolom as $f) echo "<th>{$f[0]}</th>"; ?><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr class="data">
<?php foreach ($kolom as $k => $f) {
  $v = $r[$k];
  if ($f[1] === 'rel') $v = e($rel[$k][$v] ?? '-');
  elseif ($k === 'harga') $v = rp($v);
  elseif ($f[1] === 'file') $v = $v ? '<img src="../uploads/produk/' . e($v) . '" width="50">' : '-';
  else $v = e($v);
  echo "<td>$v</td>";
} ?>
<td><a class="btn" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
<form method="post" action="hapus.php" class="hapus"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="merah">Hapus</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php require __DIR__ . '/footer.php';
