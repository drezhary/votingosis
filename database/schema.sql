-- =====================================================================
-- Skema database: Aplikasi Pemilihan Ketua OSIS (versi sederhana)
-- Satu pemilihan saja. Pengaturannya disimpan di tabel `pengaturan`
-- yang isinya selalu satu baris.
-- Target: MySQL 8 / MariaDB 10.4+ (InnoDB, utf8mb4)
-- Impor: mysql -u root -p < schema.sql
-- =====================================================================

-- Untuk mengulang dari nol saat latihan, hapus tanda komentar baris di bawah.
-- PERHATIAN: ini menghapus seluruh isi database osis_vote.
-- DROP DATABASE IF EXISTS osis_vote;

CREATE DATABASE IF NOT EXISTS osis_vote
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;
USE osis_vote;

-- ---------------------------------------------------------------------
-- 1. ADMIN (panitia yang login ke dashboard)
-- ---------------------------------------------------------------------
CREATE TABLE admin (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username       VARCHAR(50)  NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,           -- hasil password_hash(), bukan teks asli
  nama           VARCHAR(100) NOT NULL,
  dibuat_pada    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. PENGATURAN (halaman Pengaturan: nama, jadwal, buka/tutup, tampil hasil)
--    Selalu satu baris: id dikunci bernilai 1.
-- ---------------------------------------------------------------------
CREATE TABLE pengaturan (
  id            TINYINT UNSIGNED NOT NULL DEFAULT 1,
  nama          VARCHAR(150) NOT NULL,            -- mis. "Pemilihan Ketua OSIS 2026/2027"
  mulai         DATETIME     NULL,
  selesai       DATETIME     NULL,
  status        ENUM('draft','dibuka','ditutup') NOT NULL DEFAULT 'draft',
  tampil_hasil  TINYINT(1)   NOT NULL DEFAULT 0,  -- 1 = hasil boleh dilihat siswa setelah selesai
  PRIMARY KEY (id),
  CONSTRAINT ck_pengaturan_satu_baris CHECK (id = 1)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. KELAS (hanya untuk siswa; guru dan pegawai tidak punya kelas)
-- ---------------------------------------------------------------------
CREATE TABLE kelas (
  id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama  VARCHAR(30)  NOT NULL,                    -- mis. "X RPL 1"
  PRIMARY KEY (id),
  UNIQUE KEY uq_kelas_nama (nama)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. PEMILIH (master data orang yang berhak memilih)
--    nomor_induk = NIS (siswa) / NIP (guru) / ID pegawai
-- ---------------------------------------------------------------------
CREATE TABLE pemilih (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nomor_induk   VARCHAR(30)  NOT NULL,
  nama          VARCHAR(100) NOT NULL,
  jenis         ENUM('siswa','guru','pegawai') NOT NULL,
  kelas_id      INT UNSIGNED NULL,                -- wajib terisi hanya jika jenis = 'siswa'
  dibuat_pada   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pemilih_nomor_induk (nomor_induk),
  KEY idx_pemilih_jenis (jenis),
  -- RESTRICT (bukan SET NULL/CASCADE): MySQL melarang CHECK pada kolom yang
  -- dipakai FK dengan aksi CASCADE/SET NULL. Efeknya, kelas yang masih punya
  -- siswa tidak bisa dihapus.
  CONSTRAINT fk_pemilih_kelas FOREIGN KEY (kelas_id) REFERENCES kelas (id)
    ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT ck_pemilih_kelas CHECK (jenis = 'siswa' OR kelas_id IS NULL)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. KANDIDAT (pasangan calon ketua + wakil)
-- ---------------------------------------------------------------------
CREATE TABLE kandidat (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  no_urut       TINYINT UNSIGNED NOT NULL,
  nama_ketua    VARCHAR(100) NOT NULL,
  kelas_ketua   VARCHAR(30)  NULL,
  nama_wakil    VARCHAR(100) NOT NULL,
  kelas_wakil   VARCHAR(30)  NULL,
  visi          TEXT         NULL,
  misi          TEXT         NULL,                -- satu misi per baris
  foto          VARCHAR(255) NULL,                -- nama file di folder uploads/kandidat/
  PRIMARY KEY (id),
  UNIQUE KEY uq_kandidat_no_urut (no_urut)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. TOKEN (hak pilih satu pemilih)
--    Tabel ini mencatat SIAPA yang sudah memilih, tetapi TIDAK tahu
--    pilihannya. dipakai_pada IS NULL = belum memilih.
--    Tombol "Reset token" di dashboard = ganti kode, selama belum dipakai.
-- ---------------------------------------------------------------------
CREATE TABLE token (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pemilih_id    INT UNSIGNED NOT NULL,
  kode          CHAR(8)      NOT NULL,            -- huruf besar + angka
  dibuat_pada   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  dipakai_pada  DATETIME     NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_token_pemilih (pemilih_id),       -- satu orang satu hak pilih
  UNIQUE KEY uq_token_kode (kode),
  CONSTRAINT fk_token_pemilih FOREIGN KEY (pemilih_id) REFERENCES pemilih (id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. SUARA (kotak suara)
--    SENGAJA tanpa pemilih_id dan tanpa kolom waktu, supaya suara tidak
--    bisa dihubungkan ke seseorang, baik lewat relasi maupun lewat
--    kecocokan waktu dengan token.dipakai_pada.
--    Aturan saat memilih: tandai token terpakai + tambah satu baris
--    suara dalam SATU transaksi.
-- ---------------------------------------------------------------------
CREATE TABLE suara (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  kandidat_id   INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_suara_kandidat (kandidat_id),
  CONSTRAINT fk_suara_kandidat FOREIGN KEY (kandidat_id) REFERENCES kandidat (id)
    ON UPDATE CASCADE ON DELETE RESTRICT          -- kandidat yang sudah punya suara tidak bisa dihapus
) ENGINE=InnoDB;

-- =====================================================================
-- VIEW untuk kebutuhan dashboard
-- =====================================================================

-- Perolehan suara per kandidat (Beranda: "Perolehan suara sementara")
CREATE VIEW v_perolehan AS
SELECT k.id AS kandidat_id,
       k.no_urut,
       CONCAT(k.nama_ketua, ' & ', k.nama_wakil) AS pasangan,
       COUNT(s.id) AS jumlah_suara
FROM kandidat k
LEFT JOIN suara s ON s.kandidat_id = k.id
GROUP BY k.id, k.no_urut, k.nama_ketua, k.nama_wakil;

-- Partisipasi (Beranda: kartu statistik + persentase). Selalu satu baris.
CREATE VIEW v_partisipasi AS
SELECT COUNT(*)                          AS total_pemilih,
       COUNT(t.dipakai_pada)             AS sudah_memilih,
       COUNT(*) - COUNT(t.dipakai_pada)  AS belum_memilih,
       ROUND(COUNT(t.dipakai_pada) / NULLIF(COUNT(*), 0) * 100, 1) AS persen
FROM token t;

-- Daftar pemilih + status (halaman Pemilih dan "Aktivitas terbaru")
CREATE VIEW v_status_pemilih AS
SELECT p.id AS pemilih_id,
       p.nomor_induk,
       p.nama,
       p.jenis,
       kl.nama AS kelas,
       t.kode AS token,
       t.dipakai_pada,
       IF(t.dipakai_pada IS NULL, 'Belum memilih', 'Sudah memilih') AS status
FROM pemilih p
LEFT JOIN token t  ON t.pemilih_id = p.id
LEFT JOIN kelas kl ON kl.id = p.kelas_id;

-- =====================================================================
-- DATA CONTOH (cocok dengan tampilan yang sudah dibuat)
-- Hapus bagian ini jika tidak diperlukan.
-- =====================================================================

INSERT INTO kelas (nama) VALUES
  ('X RPL 1'), ('X RPL 2'), ('X Akuntansi'),
  ('XI TKR A'), ('XI TKR B'), ('XI Akuntansi');

INSERT INTO pengaturan (id, nama, mulai, selesai, status, tampil_hasil) VALUES
  (1, 'Pemilihan Ketua OSIS 2026/2027', NULL, NULL, 'draft', 0);

INSERT INTO kandidat (no_urut, nama_ketua, kelas_ketua, nama_wakil, kelas_wakil, visi, misi) VALUES
  (1, 'Dimas Aditya',  'X RPL 1',  'Putri Maharani', 'X Akuntansi',
     'OSIS yang terbuka dan aktif di setiap jurusan.',
     'Forum aspirasi bulanan\nKegiatan lintas jurusan\nLaporan kegiatan terbuka'),
  (2, 'Raka Pratama',  'X TKR A',  'Salsabila Nur',  'X RPL 2',
     'Kegiatan siswa yang berprestasi dan menyenangkan.',
     'Kompetisi antar kelas\nPelatihan kepemimpinan\nPekan kreativitas'),
  (3, 'Fajar Ramadhan','XI TKR B', 'Nabila Azzahra', 'XI Akuntansi',
     'Wadah aspirasi siswa yang didengar dan ditindaklanjuti.',
     'Kotak aspirasi digital\nTindak lanjut tiap bulan\nKolaborasi dengan guru');

INSERT INTO pemilih (nomor_induk, nama, jenis, kelas_id) VALUES
  ('2425001', 'Ahmad Fauzi',    'siswa',   1),
  ('2425002', 'Siti Aisyah',    'siswa',   4),
  ('2425003', 'Budi Santoso',   'siswa',   3),
  ('2425004', 'Dewi Lestari',   'siswa',   2),
  ('198501012010011001', 'Pak Hendra', 'guru',    NULL),
  ('PGW-001',  'Bu Rina',       'pegawai', NULL);

INSERT INTO token (pemilih_id, kode)
SELECT id, UPPER(SUBSTRING(MD5(CONCAT(id, RAND())), 1, 8)) FROM pemilih;

-- Akun admin: isi password_hash dengan hasil password_hash() dari PHP,
-- lalu hapus tanda komentar.
INSERT INTO admin (username, password_hash, nama) VALUES ('admin', '$2y$10$l5geAg3.AfBe8U74.YZFmu1NAg43vgQzNbCqgfYI.1MYIKNc7yYkC', 'Admin Panitia');

-- =====================================================================
-- RESET PEMILIHAN (untuk memulai pemilihan baru; nanti jadi tombol di dashboard)
-- Jalankan berurutan karena ada relasi antar tabel. Data pemilih dan kelas
-- dipertahankan, kandidat/suara/token dikosongkan.
-- =====================================================================
-- START TRANSACTION;
-- DELETE FROM suara;
-- DELETE FROM token;
-- DELETE FROM kandidat;
-- UPDATE pengaturan SET status = 'draft', mulai = NULL, selesai = NULL, tampil_hasil = 0 WHERE id = 1;
-- COMMIT;
-- Setelah itu buat token baru untuk semua pemilih:
-- INSERT INTO token (pemilih_id, kode)
-- SELECT id, UPPER(SUBSTRING(MD5(CONCAT(id, RAND())), 1, 8)) FROM pemilih;