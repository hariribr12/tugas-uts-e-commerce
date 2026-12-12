<?php
$f = ['nama' => ['Nama', 'text']];
$M = [
 'brand' => ['Brand', 'brand', $f], 'kategori' => ['Kategori', 'kategori', $f],
 'ukuran' => ['Ukuran', 'ukuran', $f], 'warna' => ['Warna', 'warna', $f],
 'toko' => ['Toko', 'toko', $f + ['alamat' => ['Alamat', 'text']]],
 'distributor' => ['Distributor', 'distributor', $f + ['telepon' => ['Telepon', 'text'], 'alamat' => ['Alamat', 'text']]],
 'user' => ['User', 'users', $f + ['username' => ['Username', 'text'], 'password' => ['Password', 'password']]],
 'produk' => ['Produk', 'produk', ['nama' => ['Nama Sepatu', 'text'], 'kategori_id' => ['Kategori', 'rel', 'kategori'],
   'brand_id' => ['Brand', 'rel', 'brand'], 'ukuran_id' => ['Ukuran', 'rel', 'ukuran'], 'warna_id' => ['Warna', 'rel', 'warna'],
   'distributor_id' => ['Distributor', 'rel', 'distributor'], 'toko_id' => ['Toko', 'rel', 'toko'],
   'harga' => ['Harga', 'number'], 'stok' => ['Stok', 'number'], 'gambar' => ['Gambar', 'file']]],
];
