<?php
require_once 'config/database.php';
require_once 'config/session.php';
startSession();

// Tentukan base path
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($basePath == '/' || $basePath == '\\') {
    $basePath = '';
}

// Load router dengan base path
$router = require __DIR__ . '/routes.php';

// Ambil data untuk semua halaman (optional - bisa di masing-masing halaman)
try {
    $db = new Database();
    $featuredProducts = $db->select('products', ['is_featured' => 'true'], 'created_at.desc', 3);
    if (empty($featuredProducts)) {
        $featuredProducts = $db->select('products', [], 'created_at.desc', 3);
    }
} catch (Exception $e) {
    $featuredProducts = [];
    error_log("Database error: " . $e->getMessage());
}

// Jalankan router - INI SATU-SATUNYA ROUTING
$router->run();