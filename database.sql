CREATE DATABASE IF NOT EXISTS pbo_pertemuan_11
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan_11;

CREATE TABLE IF NOT EXISTS buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(30) NOT NULL UNIQUE,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO buku (kode, judul, penulis, tahun_terbit, stok) VALUES
('BK-001', 'Pemrograman Berorientasi Objek PHP 8', 'Budi Raharjo', 2023, 10),
('BK-002', 'Desain Basis Data & SQL Modern', 'Rina Kartika', 2024, 7),
('BK-003', 'Arsitektur Aplikasi Web Terstruktur', 'Andi Pratama', 2025, 5);
