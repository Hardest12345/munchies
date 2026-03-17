<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WSMunchies - Kue Kering Berkualitas</title>
    <link rel="icon" type="image/png" href="assets/images/logo2.png">
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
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
                    <a href="index.php">
                        <img style="width: 350px; padding-top: 85px;" src="assets/images/logo.png" alt="WSCookies Logo">
                    </a>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Beranda</a></li>
                    <li><a href="profil.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : ''; ?>">Profil Kami</a></li>
                    <li><a href="produk.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'produk.php' ? 'active' : ''; ?>">Produk</a></li>
                    <li><a href="kontak.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'kontak.php' ? 'active' : ''; ?>">Kontak</a></li>
                    
                    <!-- Tombol Login/Logout -->
                    <?php
                    session_start();
                    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true):
                    ?>
                    <li><a href="admin/index.php" class="admin-link"><i class="fas fa-cog"></i> Admin</a></li>
                    <li><a href="admin/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                    <li><a href="admin/login.php" class="login-link"><i class="fas fa-lock"></i> Login</a></li>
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