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

// Cek method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Cek file
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $error = $_FILES['image']['error'] ?? 'No file uploaded';
    echo json_encode(['success' => false, 'message' => 'File upload error: ' . $error]);
    exit;
}

$file = $_FILES['image'];

// Validasi ukuran file (max 5MB)
$maxSize = $_ENV['MAX_FILE_SIZE'] ?? 5242880;
if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => 'File terlalu besar. Maksimal ' . ($maxSize / 1024 / 1024) . 'MB']);
    exit;
}

// Validasi tipe file
$allowedExtensions = explode(',', $_ENV['ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,gif,webp');
$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions)) {
    echo json_encode(['success' => false, 'message' => 'Tipe file tidak diizinkan. Izinkan: ' . implode(', ', $allowedExtensions)]);
    exit;
}

// Upload ke Supabase
$db = new Database();
$result = $db->uploadImage($file, 'products');

if ($result['success']) {
    echo json_encode([
        'success' => true,
        'path' => $result['path'],
        'url' => $result['url'],
        'message' => 'File berhasil diupload'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal upload: ' . ($result['message'] ?? 'Unknown error')
    ]);
}
?>