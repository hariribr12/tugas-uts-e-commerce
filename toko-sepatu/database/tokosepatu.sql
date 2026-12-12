CREATE DATABASE IF NOT EXISTS tokosepatu;
USE tokosepatu;
CREATE TABLE brand (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL);
CREATE TABLE kategori (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL);
CREATE TABLE ukuran (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL);
CREATE TABLE warna (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL);
CREATE TABLE distributor (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, telepon VARCHAR(30) NOT NULL, alamat VARCHAR(200) NOT NULL);
CREATE TABLE toko (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, alamat VARCHAR(200) NOT NULL);
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL);
CREATE TABLE produk (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, kategori_id INT NOT NULL, brand_id INT NOT NULL, ukuran_id INT NOT NULL, warna_id INT NOT NULL, distributor_id INT NOT NULL, toko_id INT NOT NULL, harga INT NOT NULL, stok INT NOT NULL, gambar VARCHAR(100),
  FOREIGN KEY (kategori_id) REFERENCES kategori(id),
  FOREIGN KEY (brand_id) REFERENCES brand(id),
  FOREIGN KEY (ukuran_id) REFERENCES ukuran(id),
  FOREIGN KEY (warna_id) REFERENCES warna(id),
  FOREIGN KEY (distributor_id) REFERENCES distributor(id),
  FOREIGN KEY (toko_id) REFERENCES toko(id));
CREATE TABLE pesanan (id INT AUTO_INCREMENT PRIMARY KEY, pembeli VARCHAR(100) NOT NULL, produk_id INT NOT NULL, jumlah INT NOT NULL, total BIGINT NOT NULL, bayar VARCHAR(30) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'Diproses', tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (produk_id) REFERENCES produk(id));
INSERT INTO brand (nama) VALUES ('Ventela'),('Compass'),('Aerostreet'),('Brodo');
INSERT INTO kategori (nama) VALUES ('Sneakers'),('Formal'),('Olahraga'),('Sandal');
INSERT INTO ukuran (nama) VALUES ('38'),('39'),('40'),('41'),('42'),('43');
INSERT INTO warna (nama) VALUES ('Hitam'),('Putih'),('Coklat'),('Biru');
INSERT INTO distributor (nama,telepon,alamat) VALUES ('Distributor Contoh','081200000000','Jakarta');
INSERT INTO toko (nama,alamat) VALUES ('Toko Sepatu Contoh','Jakarta');
INSERT INTO users (nama,username,password) VALUES ('Administrator','admin','$2y$12$I6GERSlEpFZTtJ8UxGTAhem1w3V8fY0njKdpEF0ZNbk9orxjv.4Zi');
INSERT INTO produk (nama,kategori_id,brand_id,ukuran_id,warna_id,distributor_id,toko_id,harga,stok) VALUES
('Sneakers Kanvas Low',1,1,3,1,1,1,250000,20),('Sneakers Klasik High',1,2,4,2,1,1,400000,12),('Pantofel Kulit',2,4,4,3,1,1,450000,8);
