# Aplikasi Pemilihan Ketua dan Wakil Ketua OSIS

Aplikasi pemilihan berbasis web menggunakan **PHP Native** (prosedural modular) dan **MySQL/MariaDB**. Memiliki dua sisi: **Panel Admin/Panitia** (`admin/`) dan **Bilik Suara Pemilih** (`vote/`).

## Struktur Folder

```text
votingosis/
├── index.php              # Entry point root (redirect ke vote/login.php)
├── config/                # Konfigurasi aplikasi & kredensial database
│   ├── app.php
│   ├── database.example.php
│   └── database.php       # Lokal (di-ignore Git)
├── app/                   # Kode inti (bootstrap, helpers, repositories, layouts)
│   ├── bootstrap.php      # Satu pintu inisialisasi (config, session, DB, helpers)
│   ├── helpers/           # url, view, flash, csrf, auth, upload
│   ├── repositories/      # Query database per entitas (admin, kandidat, kelas)
│   └── views/layouts/     # Partial layout admin & vote
├── admin/                 # Halaman panel panitia (dilindungi require_admin)
│   └── actions/           # Handler POST form admin (login_process, kandidat_store)
├── vote/                  # Halaman pemilih (login, bilik, selesai)
├── assets/                # File statis (css/app.css, css/vote.css, js/app.js)
├── uploads/               # File unggahan pengguna (uploads/kandidat/)
└── database/              # Skema & seed database (schema.sql)
```

## Cara Menjalankan Lokal

1. Salin `config/database.example.php` menjadi `config/database.php`, lalu sesuaikan kredensial MySQL.
2. Import skema database:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
3. Pastikan folder `uploads/kandidat/` dapat ditulis oleh user web server (mis. `www-data`).
4. Akses aplikasi melalui browser:
   - Pemilih: `http://localhost/votingosis/` (redirect otomatis ke `vote/login.php`)
   - Panel Panitia: `http://localhost/votingosis/admin/login.php`

## Konvensi Pengembangan Fitur Baru

- **Query SQL** taruh di `app/repositories/<entitas>_repository.php` menggunakan prepared statement.
- **Handler form (`POST`)** taruh di `admin/actions/` atau `vote/actions/`, selalu sertakan `csrf_verify()`, flash message, dan redirect (pola PRG).
- **Halaman tampilan** cukup memanggil `require_once __DIR__ . '/../app/bootstrap.php';`, guard auth (`require_admin()` untuk admin), repository, lalu layout dari `app/views/layouts/`.
- **Output HTML** selalu di-escape memakai helper `e($nilai)`.
