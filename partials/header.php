<?php
// partials/header.php

// Cek dan mulai session dengan aman
require_once __DIR__ .'/../config/session.php';
startSession(); 

$faviconPath = __DIR__ . '/assets/images/logo2.png';
$faviconVersion = file_exists($faviconPath) ? filemtime($faviconPath) : time();

// Hitung base path SEKALI di awal
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($basePath === '\\' || $basePath === '/') {
    $basePath = '';
}

// Hitung current path SEKALI di awal
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$basePathTrim = trim($basePath, '/');
if ($basePathTrim !== '' && strpos($currentPath, $basePathTrim) === 0) {
    $currentPath = trim(substr($currentPath, strlen($basePathTrim)), '/');
}

// Cek apakah function sudah didefinisikan
if (!function_exists('navActive')) {
    function navActive($path, $currentPath) {
        $path = trim($path, '/');
        if ($path === '') {
            return $currentPath === '' ? 'active' : '';
        }
        return $currentPath === $path ? 'active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WSMunchies - Kue Kering Berkualitas</title>
    <link rel="icon" type="image/png" href="/assets/images/logo2.png?v=<?php echo $faviconVersion; ?>">
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo $basePath ? $basePath . '/assets/css/style.css' : '/assets/css/style.css'; ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <a href="<?php echo $basePath ? $basePath . '/' : '/'; ?>">
                        <img style="width: 350px; padding-top: 85px;" src="<?php echo $basePath ? $basePath . '/assets/images/logo.png' : '/assets/images/logo.png'; ?>" alt="WSCookies Logo">
                    </a>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="<?php echo $basePath ? $basePath . '/' : '/'; ?>" class="<?php echo navActive('', $currentPath); ?>">Beranda</a></li>
                    <li><a href="<?php echo $basePath ? $basePath . '/profil' : '/profil'; ?>" class="<?php echo navActive('profil', $currentPath); ?>">Profil Kami</a></li>
                    <li><a href="<?php echo $basePath ? $basePath . '/produk' : '/produk'; ?>" class="<?php echo navActive('produk', $currentPath); ?>">Produk</a></li>
                    <li><a href="<?php echo $basePath ? $basePath . '/kontak' : '/kontak'; ?>" class="<?php echo navActive('kontak', $currentPath); ?>">Kontak</a></li>
                    
                    <!-- Tombol Login/Logout -->
                    <?php
                    // Session sudah dimulai di atas, langsung gunakan saja
                    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true):
                    ?>
                    <li><a href="<?php echo $basePath ? $basePath . '/admin' : '/admin'; ?>" class="admin-link"><i class="fas fa-cog"></i> Admin</a></li>
                    <li><a href="<?php echo $basePath ? $basePath . '/admin/logout.php' : '/admin/logout.php'; ?>" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                    <li><a href="<?php echo $basePath ? $basePath . '/admin/login.php' : '/admin/login.php'; ?>" class="login-link"><i class="fas fa-lock"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
                
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>
    <main>