<?php $b = $base ?? ''; ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Toko Sepatu</title><link rel="stylesheet" href="<?= $b ?>css/style.css"></head><body>
<nav><b>👟 Toko Sepatu</b><a href="<?= $b ?>index.php">Dashboard</a>
<?php foreach (['produk','brand','kategori','ukuran','warna','distributor','toko','user','pesanan'] as $m): ?>
<a href="<?= $b . $m ?>/index.php"><?= ucfirst($m) ?></a>
<?php endforeach; ?>
<a href="<?= $b ?>pesanan/checkout.php">Checkout</a><a href="<?= $b ?>logout.php">Logout</a></nav>
<main><h1><?= e($judul) ?></h1>
