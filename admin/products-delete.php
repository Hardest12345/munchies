<?php
require_once '../config/database.php';

header('Content-Type: application/json');

// Cek login
require_once '../config/session.php';
startSession(); 
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID produk tidak diberikan']);
    exit;
}

$id = $_GET['id'];
$db = new Database();

// Ambil data produk untuk mendapatkan path gambar
$product = $db->select('products', ['id' => $id]);
if (empty($product)) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit;
}

$product = $product[0];

// Hapus gambar dari storage jika menggunakan upload
if (isset($product['image_url']) && !empty($product['image_url'])) {
    // Extract path dari URL
    $urlParts = parse_url($product['image_url']);
    $path = ltrim($urlParts['path'], '/');
    
    // Hapus dari storage jika path mengandung bucket name
    if (strpos($path, $_ENV['SUPABASE_BUCKET']) !== false) {
        $path = str_replace('storage/v1/object/public/' . $_ENV['SUPABASE_BUCKET'] . '/', '', $product['image_url']);
        $db->deleteImage($path);
    }
}

// Hapus produk dari database
$result = $db->delete('products', 'id', $id);

if ($result !== false) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus produk']);
}
?>