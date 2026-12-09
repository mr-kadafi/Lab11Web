<?php

// Memulai session sebelum output HTML
session_start();

// Memanggil class yang dibutuhkan
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Membuat objek database dan autentikasi
$db = new Database();
$auth = new Auth($db);

// Membaca URL dari PATH_INFO atau URL lama berbasis /index.php/modul/halaman
$path = $_SERVER["PATH_INFO"] ?? "";

if ($path === "" || $path === "/") {
    $requestUri = parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH) ?: "";
    $scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
    $basePath = rtrim(str_replace("\\", "/", dirname($scriptName)), "/");
    $requestPath = str_replace("\\", "/", $requestUri);

    if (
        $basePath !== "" &&
        $basePath !== "." &&
        str_starts_with($requestPath, $basePath . "/index.php/")
    ) {
        $path = substr($requestPath, strlen($basePath . "/index.php"));
    } elseif (
        $basePath !== "" &&
        $basePath !== "." &&
        str_starts_with($requestPath, $basePath . "/")
    ) {
        $path = substr($requestPath, strlen($basePath));
    } elseif (isset($_GET["route"])) {
        $path = "/" . trim((string) $_GET["route"], "/");
    } else {
        $path = "/barang/index";
    }
}

// Memisahkan URL menjadi beberapa bagian
$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan modul dan halaman
$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [
    // Modul Artikel
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",

    // Modul Barang
    "barang/index"   => __DIR__ . "/module/barang/index.php",
    "barang/tambah"  => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"    => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"   => __DIR__ . "/module/barang/hapus.php",

    // Modul Autentikasi
    "auth/register"  => __DIR__ . "/module/auth/register.php",
    "auth/login"     => __DIR__ . "/module/auth/login.php",
    "auth/logout"    => __DIR__ . "/module/auth/logout.php",

    // Modul Profil dan Admin
    "profil/index"   => __DIR__ . "/module/profile/index.php",
    "admin/kelola"   => __DIR__ . "/module/admin/kelola.php",
];

// Menentukan route
$routeKey = $module . "/" . $page;

// Menentukan URL dasar aplikasi
$scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$indexPosition = strpos($scriptName, "/index.php");

if ($indexPosition !== false) {
    $baseUrl = substr($scriptName, 0, $indexPosition);
} else {
    $baseUrl = rtrim(str_replace("\\", "/", dirname($scriptName)), "/");

    if ($baseUrl === ".") {
        $baseUrl = "";
    }
}

// Route yang hanya dapat diakses setelah login
$protectedRoutes = [
    "artikel/tambah",
    "artikel/ubah",
    "barang/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "profil/index",
    "admin/kelola"
];

// Memeriksa apakah pengguna sudah login
if (
    in_array($routeKey, $protectedRoutes, true) &&
    !$auth->check()
) {
    header("Location: " . $baseUrl . "/index.php/auth/login", true, 303);
    exit;
}

// Memeriksa hak akses khusus admin
if (
    $routeKey === "admin/kelola" &&
    $auth->user()["role"] !== "admin"
) {
    http_response_code(403);
    $pageContent = "<h2>403 - Akses ditolak</h2>
                    <p>Halaman ini hanya dapat diakses oleh admin.</p>";
} elseif (isset($routes[$routeKey])) {

    // Render konten sebelum template agar route dapat mengirim redirect
    $redirectUrl = null;

    ob_start();
    require $routes[$routeKey];
    $pageContent = ob_get_clean();

    if (!empty($redirectUrl)) {
        header("Location: " . $redirectUrl, true, 303);
        exit;
    }
} else {
    // Halaman tidak ditemukan
    http_response_code(404);
    $pageContent = "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil template
include __DIR__ . "/template/header.php";

echo $pageContent;

include __DIR__ . "/template/footer.php";
