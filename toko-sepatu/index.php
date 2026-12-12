<?php
require 'partials/auth.php';
$judul = 'Dashboard'; require 'partials/header.php';
$s = q("SELECT (SELECT COUNT(*) FROM produk) a, (SELECT COALESCE(SUM(stok),0) FROM produk) b, (SELECT COUNT(*) FROM pesanan WHERE status='Diproses') c, (SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='Selesai') d")->fetch_assoc();
?>
<div class="kisi">
<div class="kartu">Total Sepatu<h2><?= $s['a'] ?></h2></div><div class="kartu">Total Stok<h2><?= $s['b'] ?></h2></div>
<div class="kartu">Diproses<h2><?= $s['c'] ?></h2></div><div class="kartu">Pendapatan<h2><?= rp($s['d']) ?></h2></div>
</div>
<?php require 'partials/footer.php';
