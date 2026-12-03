<?php
// index.php - FRONT CONTROLLER sekaligus ROUTER.
// Semua request masuk lewat file ini (didukung .htaccess), lalu diarahkan ke modul.
session_start();
ob_start();   // agar redirect (header) tetap bisa dipanggil dari dalam modul

// true  : URL ringkas /user/tambah (butuh mod_rewrite + .htaccess)
// false : URL /index.php/user/tambah (tanpa rewrite)
const USE_REWRITE = true;

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Helper.php";

// Membaca path, contoh: /user/tambah -> ["user", "tambah"]
$path     = $_SERVER["PATH_INFO"] ?? "/user/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "user";
$page     = $segments[1] ?? "index";

// WHITELIST route: hanya route di daftar ini yang boleh dimuat.
$routes = [
    "user/index"  => ["file" => __DIR__ . "/module/user/index.php",  "title" => "Daftar Pengguna"],
    "user/tambah" => ["file" => __DIR__ . "/module/user/tambah.php", "title" => "Tambah Pengguna"],
    "user/ubah"   => ["file" => __DIR__ . "/module/user/ubah.php",   "title" => "Ubah Pengguna"],
    "user/hapus"  => ["file" => __DIR__ . "/module/user/hapus.php",  "title" => "Hapus Pengguna"],
];

$routeKey = $module . "/" . $page;

if (count($segments) <= 2 && isset($routes[$routeKey])) {
    $pageTitle   = $routes[$routeKey]["title"];
    $contentFile = $routes[$routeKey]["file"];
} else {
    http_response_code(404);
    $routeKey    = "";
    $pageTitle   = "404 - Tidak ditemukan";
    $contentFile = __DIR__ . "/template/404.php";
}

include __DIR__ . "/template/header.php";
require $contentFile;
include __DIR__ . "/template/footer.php";

ob_end_flush();
