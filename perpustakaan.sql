CREATE DATABASE IF NOT EXISTS perpustakaan_db;
USE perpustakaan_db;

CREATE TABLE IF NOT EXISTS buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  penulis VARCHAR(150) NOT NULL,
  stok INT NOT NULL DEFAULT 1
);

INSERT INTO buku (judul, penulis, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 5),
('Bumi Manusia', 'Pramoedya Ananta Toer', 3),
('Filosofi Teras', 'Henry Manampiring', 4);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
