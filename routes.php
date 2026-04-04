<?php
// routes.php
require_once __DIR__ . '/routes/router.php';

// Base path dari index.php sudah didefinisikan
if (!isset($router) || !($router instanceof Router)) {
    $router = new Router($basePath ?? '');
}

// Definisikan rute - HAPUS duplikasi
$router->get('', function() {
    require __DIR__ . '/home.php';
});

$router->get('home', function() {
    require __DIR__ . '/home.php';
});

$router->get('produk', function() {
    require __DIR__ . '/produk.php';
});

$router->get('profil', function() {
    require __DIR__ . '/profil.php';
});

$router->get('kontak', function() {
    require __DIR__ . '/kontak.php';
});

// Fallback untuk .php (opsional)
$router->get('index.php', function() {
    require __DIR__ . '/home.php';
});

$router->get('produk.php', function() {
    require __DIR__ . '/produk.php';
});

$router->get('profil.php', function() {
    require __DIR__ . '/profil.php';
});

$router->get('kontak.php', function() {
    require __DIR__ . '/kontak.php';
});

$router->get('admin', function() {
    header('Location: /munchiesv2/admin/dashboard');
    exit;
});

// Not Found
$router->setNotFound(function() {
    http_response_code(404);
    echo '<!doctype html><html><head><title>404 Not Found</title></head><body>';
    echo '<h1>404 - Halaman tidak ditemukan</h1>';
    echo '<p>Maaf, halaman yang Anda minta tidak tersedia.</p>';
    echo '<p><a href="/munchiesv2/">Kembali ke Beranda</a></p>';
    echo '</body></html>';
});

return $router;