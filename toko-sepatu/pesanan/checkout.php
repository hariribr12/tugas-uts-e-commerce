<?php
$base = '../'; require '../partials/auth.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_token();
  $nama = trim($_POST['pembeli'] ?? '');
  $bayar = ($_POST['bayar'] ?? '') === 'COD' ? 'COD' : 'Transfer Bank';
  $item = array_filter(array_map('intval', $_POST['qty'] ?? []), fn($n) => $n > 0);
  if ($nama === '' || !$item) $err = 'Isi nama pembeli dan jumlah minimal satu sepatu.';
  else {
    $db->begin_transaction();
    foreach ($item as $id => $n) {
      $u = $db->prepare('UPDATE produk SET stok=stok-? WHERE id=? AND stok>=?');
      $u->execute([$n, $id, $n]);
      if ($u->affected_rows < 1) { $err = 'Stok tidak cukup.'; break; }
      q('INSERT INTO pesanan (pembeli,produk_id,jumlah,total,bayar) SELECT ?,id,?,harga*?,? FROM produk WHERE id=?', [$nama, $n, $n, $bayar, $id]);
    }
    if ($err) $db->rollback();
    else { $db->commit(); header('Location: index.php'); exit; }
  }
}
$judul = 'Checkout'; require '../partials/header.php';
if ($err) echo '<p class="err">' . e($err) . '</p>';
?>
<form method="post" class="kartu"><?= csrf() ?>
<?php foreach (q('SELECT * FROM produk WHERE stok>0') as $p): ?>
<label><?= e($p['nama']) ?> — <?= rp($p['harga']) ?> (stok <?= $p['stok'] ?>)
<input type="number" class="qty" data-harga="<?= $p['harga'] ?>" name="qty[<?= $p['id'] ?>]" min="0" max="<?= $p['stok'] ?>" value="0"></label>
<?php endforeach; ?>
<p><b>Total: <span id="total">Rp 0</span></b></p>
<label>Nama Pembeli <input name="pembeli" required></label>
<label>Pembayaran <select name="bayar"><option>Transfer Bank</option><option>COD</option></select></label>
<button>Checkout</button></form>
<?php require '../partials/footer.php';
