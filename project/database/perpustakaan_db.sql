-- ============================================================
--  Perpustakaan Mini  |  TP10 DPBO  |  Arsitektur MVVM (PHP Native)
--  Import file ini lewat phpMyAdmin atau: mysql -u root < perpustakaan_db.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS perpustakaan_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE perpustakaan_db;

-- Hapus tabel dari yang paling "anak" supaya tidak bentrok dengan Foreign Key
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS penerbit;
DROP TABLE IF EXISTS kategori;

-- ------------------------------------------------------------
-- 1. kategori
-- ------------------------------------------------------------
CREATE TABLE kategori (
  id_kategori   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(100)  NOT NULL,
  deskripsi     TEXT          NULL,
  PRIMARY KEY (id_kategori)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. penerbit
-- ------------------------------------------------------------
CREATE TABLE penerbit (
  id_penerbit   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_penerbit VARCHAR(120)  NOT NULL,
  kota          VARCHAR(80)   NOT NULL,
  PRIMARY KEY (id_penerbit)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. anggota
-- ------------------------------------------------------------
CREATE TABLE anggota (
  id_anggota INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama       VARCHAR(100)  NOT NULL,
  email      VARCHAR(120)  NOT NULL,
  telepon    VARCHAR(20)   NULL,
  alamat     VARCHAR(255)  NULL,
  PRIMARY KEY (id_anggota),
  UNIQUE KEY uq_anggota_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. buku  (FK -> kategori, FK -> penerbit)
-- ------------------------------------------------------------
CREATE TABLE buku (
  id_buku      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul        VARCHAR(200)  NOT NULL,
  pengarang    VARCHAR(120)  NOT NULL,
  tahun_terbit SMALLINT UNSIGNED NOT NULL,
  stok         INT UNSIGNED  NOT NULL DEFAULT 0,
  id_kategori  INT UNSIGNED  NOT NULL,
  id_penerbit  INT UNSIGNED  NOT NULL,
  PRIMARY KEY (id_buku),
  CONSTRAINT fk_buku_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori (id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_buku_penerbit FOREIGN KEY (id_penerbit)
    REFERENCES penerbit (id_penerbit) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. peminjaman  (FK -> anggota, FK -> buku)
-- ------------------------------------------------------------
CREATE TABLE peminjaman (
  id_peminjaman   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_anggota      INT UNSIGNED NOT NULL,
  id_buku         INT UNSIGNED NOT NULL,
  tanggal_pinjam  DATE         NOT NULL,
  tanggal_kembali DATE         NULL,
  status          ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
  PRIMARY KEY (id_peminjaman),
  CONSTRAINT fk_pinjam_anggota FOREIGN KEY (id_anggota)
    REFERENCES anggota (id_anggota) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pinjam_buku FOREIGN KEY (id_buku)
    REFERENCES buku (id_buku) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
--  Data contoh
-- ============================================================
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
  ('Novel',             'Karya fiksi berbentuk prosa panjang.'),
  ('Teknologi',         'Buku seputar pemrograman, basis data, dan teknologi informasi.'),
  ('Pengembangan Diri', 'Buku tentang kebiasaan, mindset, dan produktivitas.'),
  ('Sains',             'Buku populer tentang ilmu pengetahuan alam.'),
  ('Sejarah',           'Buku tentang peristiwa dan perkembangan peradaban.');

INSERT INTO penerbit (nama_penerbit, kota) VALUES
  ('Gramedia Pustaka Utama', 'Jakarta'),
  ('Bentang Pustaka',        'Yogyakarta'),
  ('Penerbit Informatika',   'Bandung'),
  ('Penerbit Buku Kompas',   'Jakarta');

INSERT INTO anggota (nama, email, telepon, alamat) VALUES
  ('Alya Putri Rahma',   'alya.putri@example.com',   '081234567801', 'Jl. Dago No. 12, Bandung'),
  ('Raka Pratama',       'raka.pratama@example.com', '081234567802', 'Jl. Setiabudi No. 45, Bandung'),
  ('Dewi Anggraini',     'dewi.anggraini@example.com','081234567803', 'Jl. Cihampelas No. 8, Bandung'),
  ('Fajar Nugraha',      'fajar.nugraha@example.com','081234567804', 'Jl. Buah Batu No. 77, Bandung'),
  ('Salsabila Khairunnisa','salsabila.k@example.com','081234567805', 'Jl. Lembang No. 3, Bandung Barat');

INSERT INTO buku (judul, pengarang, tahun_terbit, stok, id_kategori, id_penerbit) VALUES
  ('Laskar Pelangi',                    'Andrea Hirata',          2005, 5, 1, 2),
  ('Negeri 5 Menara',                   'Ahmad Fuadi',            2009, 4, 1, 1),
  ('Filosofi Teras',                    'Henry Manampiring',      2018, 4, 3, 4),
  ('Atomic Habits',                     'James Clear',            2019, 6, 3, 1),
  ('Pemrograman Web dengan PHP Native', 'Budi Santoso',           2022, 3, 2, 3),
  ('Basis Data dan SQL Praktis',        'Siti Rahmawati',         2021, 3, 2, 3),
  ('Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari',  2017, 2, 5, 1),
  ('Astrophysics for People in a Hurry','Neil deGrasse Tyson',    2017, 2, 4, 1);

INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES
  (1, 1, '2026-11-20', '2026-11-27', 'Dikembalikan'),
  (2, 5, '2026-11-25', NULL,         'Dipinjam'),
  (3, 4, '2026-11-28', '2026-12-03', 'Dikembalikan'),
  (4, 3, '2026-12-01', NULL,         'Dipinjam'),
  (5, 7, '2026-12-03', NULL,         'Dipinjam'),
  (1, 6, '2026-12-05', NULL,         'Dipinjam');
