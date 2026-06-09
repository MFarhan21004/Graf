-- Database untuk Sistem Pencarian Rute Terpendek Antar Ruangan Sekolah
-- Algoritma Dijkstra

CREATE DATABASE IF NOT EXISTS sekolah_dijkstra
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sekolah_dijkstra;

DROP TABLE IF EXISTS jalur;
DROP TABLE IF EXISTS ruangan;

CREATE TABLE ruangan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  pos_x INT NOT NULL DEFAULT 100,
  pos_y INT NOT NULL DEFAULT 100
) ENGINE=InnoDB;

CREATE TABLE jalur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dari_id INT NOT NULL,
  ke_id INT NOT NULL,
  jarak INT NOT NULL,
  FOREIGN KEY (dari_id) REFERENCES ruangan(id) ON DELETE CASCADE,
  FOREIGN KEY (ke_id)   REFERENCES ruangan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data awal ruangan
INSERT INTO ruangan (id, nama, pos_x, pos_y) VALUES
(1,  'Ruang Guru',   120, 120),
(2,  'TU',           320, 100),
(3,  'Perpustakaan', 520, 160),
(4,  'Aula',         220, 300),
(5,  'Lab Komputer', 460, 360),
(6,  'Kantin',       640, 300),
(7,  'Mushola',      100, 320),
(8,  'UKS',          380, 220),
(9,  'Lab IPA',      560,  60),
(10, 'Lapangan',     300, 440);

-- Data awal jalur (6 awal + 5 tambahan)
INSERT INTO jalur (dari_id, ke_id, jarak) VALUES
(1, 2, 10),
(2, 3, 15),
(2, 4, 25),
(1, 4, 30),
(4, 5, 10),
(3, 5, 20),
-- tambahan
(5, 6, 12),
(3, 9,  8),
(2, 8,  9),
(1, 7, 18),
(4, 10, 14);
