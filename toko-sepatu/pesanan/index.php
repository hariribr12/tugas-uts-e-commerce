<?php
$base = '../'; require '../partials/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_token();
  if (in_array($_POST['status'] ?? '', ['Diproses','Dikirim','Selesai'])) q('UPDATE pesanan SET status=? WHERE id=?', [$_POST['status'], (int)$_POST['id']]);
  header('Location: index.php'); exit;
}
$judul = 'Pesanan'; require '../partials/header.php';
?>
<p><a class="btn" href="checkout.php">+ Checkout</a> <input id="cari" placeholder="Cari..."></p>
<div class="scroll"><table><tr><th>Tanggal</th><th>Pembeli</th><th>Sepatu</th><th>Jumlah</th><th>Total</th><th>Bayar</th><th>Status</th></tr>
<?php foreach (q('SELECT s.*, p.nama FROM pesanan s JOIN produk p ON p.id=s.produk_id ORDER BY s.id DESC') as $r): ?>
<tr class="data"><td><?= e($r['tanggal']) ?></td><td><?= e($r['pembeli']) ?></td><td><?= e($r['nama']) ?></td><td><?= $r['jumlah'] ?></td><td><?= rp($r['total']) ?></td><td><?= e($r['bayar']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status" onchange="this.form.submit()">
<?php foreach (['Diproses','Dikirim','Selesai'] as $s): ?><option <?= $s === $r['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></form></td></tr>
<?php endforeach; ?></table></div>
<?php require '../partials/footer.php';
