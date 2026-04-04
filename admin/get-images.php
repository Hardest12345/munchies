<?php
require_once '../config/database.php';

header('Content-Type: application/json');

// Cek login
require_once '../config/session.php';
startSession(); 
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode([]);
    exit;
}

$db = new Database();
$images = $db->listImages('products');

$result = [];
if (!empty($images)) {
    foreach ($images as $image) {
        $result[] = [
            'name' => basename($image['name']),
            'path' => $image['name'],
            'url' => $db->getPublicUrl($image['name'])
        ];
    }
}

echo json_encode($result);
?>