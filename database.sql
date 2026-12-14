-- Database RuteLibur (NIM 251011750057)
CREATE DATABASE IF NOT EXISTS uas_251011750057;
USE uas_251011750057;

CREATE TABLE login (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE wisata (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  lokasi VARCHAR(100) NOT NULL,
  kategori VARCHAR(30) NOT NULL,
  harga_tiket INT NOT NULL DEFAULT 0,
  pengunjung INT NOT NULL DEFAULT 0,
  jam_buka VARCHAR(30) NOT NULL,
  foto VARCHAR(100) NOT NULL
);

-- Akun awal: admin / admin123
INSERT INTO login (username, password) VALUES ('admin', '$2y$10$7JmsUXIYxGQcWWyj6.y1Q.eSQQhOye3/eFEWGfLsni6vFLmbqAsH6');

INSERT INTO wisata (nama, lokasi, kategori, harga_tiket, pengunjung, jam_buka, foto) VALUES
('Pantai Kuta','Badung, Bali','Pantai',10000,850,'06.00 - 18.00','wisata1.jpg'),
('Gunung Bromo','Probolinggo, Jawa Timur','Gunung',35000,420,'03.00 - 17.00','wisata2.jpg'),
('Candi Borobudur','Magelang, Jawa Tengah','Sejarah',50000,610,'06.30 - 16.30','wisata3.jpg'),
('Raja Ampat','Raja Ampat, Papua Barat Daya','Pulau',500000,75,'08.00 - 17.00','wisata4.jpg'),
('Danau Toba','Sumatera Utara','Danau',15000,300,'07.00 - 18.00','wisata5.jpg');
