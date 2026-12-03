# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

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

## Langkah Pengujian
1. Buka `/Lab10Web/lab10_php_oop/` : daftar pengguna tampil.
2. Tambah pengguna (coba email salah, email duplikat, dan nama dengan tanda kutip seperti `O'Connor`).
3. Ubah pengguna, lalu hapus pengguna (muncul konfirmasi).
4. Buka `/Lab10Web/lab10_php_oop/admin/rahasia` : harus tampil 404.
5. Buka `/Lab10Web/lab10_php_oop/user/hapus` lewat URL (GET) : data tidak terhapus.

## Kendala dan Solusi
(Isi dengan kendala Anda sendiri.)

## Screenshot
Class Mobil, class Form, penggunaan Form, koneksi Database, struktur direktori, template, routing, dan hasil pengujian CRUD.
