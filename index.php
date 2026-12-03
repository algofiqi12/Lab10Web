<?php
/**
 * index.php - Front Controller + Router
 * Semua request masuk lewat sini. Format URL: /<modul>/<halaman>
 * Hanya route yang terdaftar di $routes (whitelist) yang boleh dimuat.
 */
session_start();

require_once __DIR__ . '/config.php';              // $config (nama aplikasi dll. tidak di sini)
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/helpers/functions.php';

define('APP_NAME', 'Lab10Web');
// folder tempat index.php berada, mis. "/Lab10Web"
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

/* ---------- 1. ambil path dari URL ---------- */
$path = $_SERVER['PATH_INFO'] ?? '';
if ($path === '') {
    // cadangan bila PATH_INFO kosong: ambil dari REQUEST_URI
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (BASE_URL !== '' && strpos($path, BASE_URL) === 0) {
        $path = substr($path, strlen(BASE_URL));
    }
    $path = preg_replace('#^/index\.php#', '', $path);
}
$path     = rawurldecode($path);
$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));

$module = $segments[0] ?? 'home';
$page   = $segments[1] ?? 'index';
$route  = $module . '/' . $page;

/* ---------- 2. whitelist route ---------- */
$routes = [
    'home/index'   => __DIR__ . '/module/home/index.php',
    'about/index'  => __DIR__ . '/module/about/index.php',
    'user/index'   => __DIR__ . '/module/user/index.php',
    'user/tambah'  => __DIR__ . '/module/user/tambah.php',
    'user/ubah'    => __DIR__ . '/module/user/ubah.php',
    'user/hapus'   => __DIR__ . '/module/user/hapus.php',
    'auth/login'   => __DIR__ . '/module/auth/login.php',
    'auth/logout'  => __DIR__ . '/module/auth/logout.php',
];
// route yang hanya boleh dibuka setelah login
$butuhLogin = ['user/index', 'user/tambah', 'user/ubah', 'user/hapus'];

if (count($segments) > 2 || !array_key_exists($route, $routes)) {
    http_response_code(404);
    $module = '404';
    $contentFile = __DIR__ . '/template/404.php';
} else {
    if (in_array($route, $butuhLogin, true) && !sudahLogin()) {
        setFlash('gagal', 'Silakan login terlebih dahulu.');
        redirect('auth/login');
    }
    $contentFile = $routes[$route];
}

/* ---------- 3. jalankan modul (di-buffer agar bisa redirect & set $judul) ---------- */
ob_start();
try {
    $db = new Database();
    require $contentFile;
    $konten = ob_get_clean();
} catch (Throwable $e) {
    ob_end_clean();
    error_log($e->getMessage());
    http_response_code(500);
    $pesanError = ($e instanceof RuntimeException)
        ? $e->getMessage()
        : 'Terjadi kesalahan pada server.';
    ob_start();
    require __DIR__ . '/template/500.php';
    $konten = ob_get_clean();
}

include __DIR__ . '/template/header.php';
echo $konten;
include __DIR__ . '/template/footer.php';
