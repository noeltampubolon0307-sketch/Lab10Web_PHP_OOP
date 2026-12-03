# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: class & object, class library (`Form`, `Database`), serta
kerangka aplikasi modular dengan front controller, routing whitelist, template, dan URL rewrite.
Aplikasi CRUD dari **Lab9Web** (PDO + routing `?page=`) diintegrasikan ke struktur OOP + modular ini.

| Keterangan      | Data                          |
| --------------- | ----------------------------- |
| **Nama**        | Noel Marihot Tampubolon       |
| **Kelas**       | I251D                         |
| **NIM**         | 312510419                     |
| **Mata Kuliah** | Pemrograman Web               |
| **Dosen**       | Agung Nugroho, S.Kom., M.Kom. |

## Deskripsi Project
Kumpulan latihan PHP OOP: class dan object, class library Form, class Database (MySQLi + prepared statement),
serta aplikasi CRUD modular dengan front controller, routing whitelist, template bersama, dan URL rewrite.

| Folder | Isi |
|---|---|
| `latihan1_class_object/` | Latihan 1: class `Mahasiswa` (dan praktik class `Mobil`) |
| `latihan2_form/` | Latihan 2: pengembangan class `Form` (date, required, default, halaman penerima POST) |
| `latihan3_database/` | Latihan 3: class `Database`, uji koneksi, CRUD dengan pesan berhasil/gagal |
| `lab10_php_oop/` | Tugas Integrasi Utama: aplikasi CRUD modular (module user) |

## Kebutuhan Perangkat
PHP 8.0+, Apache dengan `mod_rewrite`, MySQL/MariaDB (XAMPP/Laragon), browser, Visual Studio Code.

## Instalasi dan Konfigurasi Database
1. Salin folder `Lab10Web` ke `htdocs` (XAMPP).
2. Jalankan Apache dan MySQL, buka `http://localhost/phpmyadmin`, tab **SQL**, tempel isi `latihan3_database/database.sql` lalu **Go**
   (membuat database `latihan_oop`, tabel `users`, dan 2 data contoh; file yang sama ada di `lab10_php_oop/database.sql`).
3. Sesuaikan `config.php` (di `latihan3_database/` dan `lab10_php_oop/`) bila kredensial MySQL berbeda. Default: root tanpa password.

## Alamat Pengujian
- Latihan 1: `http://localhost/Lab10Web/latihan1_class_object/mahasiswa.php` dan `.../mobil.php`
- Latihan 2: `http://localhost/Lab10Web/latihan2_form/form_input.php`
- Latihan 3: `http://localhost/Lab10Web/latihan3_database/uji_koneksi.php` lalu `.../user.php`
- Tugas integrasi: `http://localhost/Lab10Web/lab10_php_oop/`

## Struktur Folder Tugas Integrasi
```
lab10_php_oop/
├── .htaccess          # URL rewrite ke index.php
├── config.php         # konfigurasi koneksi database
├── index.php          # front controller + router (whitelist)
├── database.sql
├── class/
│   ├── Database.php   # koneksi dan operasi data (prepared statement)
│   ├── Form.php       # pembuat form dinamis
│   └── Helper.php     # escaping, URL, flash message, CSRF
├── module/user/       # index, tambah, ubah, hapus, _form (fungsi bersama)
├── template/          # header, sidebar, footer, 404
└── assets/css/style.css
```

## Daftar Route
| Route | File | Keterangan |
|---|---|---|
| `/user/index` (default) | module/user/index.php | daftar pengguna |
| `/user/tambah` | module/user/tambah.php | form tambah (class Form) |
| `/user/ubah?id=N` | module/user/ubah.php | form ubah (class Form) |
| `/user/hapus` | module/user/hapus.php | hapus, hanya POST + token CSRF |
| selain itu | template/404.php | HTTP 404 |

Jika `.htaccess` belum berfungsi, ubah `const USE_REWRITE = true;` menjadi `false` di `index.php`;
URL menjadi `.../index.php/user/index`.

## Penjelasan: Mengapa Input Tidak Boleh Langsung Digabung ke SQL

Jika nilai input digabung ke string SQL, pengguna bisa menyisipkan potongan SQL (SQL injection),
misalnya `' OR 1=1 --` atau `'; DROP TABLE users; --`. Dengan prepared statement, struktur query dikirim
terpisah dari datanya sehingga nilai selalu diperlakukan sebagai data. Nama tabel/kolom tidak bisa
di-bind, jadi `Database` memvalidasinya dengan regex dan `get()` hanya menerima urutan `kolom [ASC|DESC]`.

## Perubahan dari Lab9Web

- Routing `index.php?page=user/list` diganti PATH_INFO + `.htaccess`: `/user/index`.
- Akses database dari PDO diganti class `Database` (MySQLi, prepared statement).
- Form HTML manual diganti class `Form` (token CSRF lewat `addHidden`).
- `views/` menjadi `template/` (+ sidebar), `modules/` menjadi `module/`, `config/database.php` menjadi `config.php`.
- Nama route CRUD: `list/add/edit/delete` menjadi `index/tambah/ubah/hapus`.
- Login memakai `password_verify` terhadap hash, ditambah CSRF dan `session_regenerate_id`.

## Kendala dan Solusi

| Kendala                                                                              | Solusi                                                                                               |
| ------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------- |
| Router Lab9 memakai query string `?page=`, sedangkan Praktikum 10 memakai path URL   | Memakai PATH_INFO dan aturan `RewriteRule ^(.*)$ index.php/$1` di `.htaccess`                        |
| `Cannot modify header information` saat `redirect` dipanggil setelah template dimuat | `ob_start()` di `index.php` dan fungsi `redirect()` yang membersihkan buffer sebelum mengirim header |
| Email duplikat menyebabkan error database (kolom `UNIQUE`)                           | Menangkap `mysqli_sql_exception` kode 1062 dan menampilkan pesan pada field email                    |
| URL/CSS rusak jika nama folder berbeda                                               | `BASE_URL` dihitung otomatis dari `SCRIPT_NAME`; `RewriteBase` disesuaikan dengan lokasi folder 04   |
| Password admin tertulis polos di kode Lab9                                           | Disimpan sebagai hash di `config.php`, diverifikasi dengan `password_verify`                         |
