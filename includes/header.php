<?php
if (!isset($conn)) {
    require_once 'config.php';
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>HIMPALA</title>
    <link rel="icon" href="assets/img/logo.png">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <?php if (isset($extra_css)): ?>
        <?php echo $extra_css; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <img src="<?php echo SITE_URL; ?>/assets/img/Logo.png" alt="HIMPALA Logo">
                    <span>HIMPALA ESA UNGGUL</span>
                </div>
                
                <div class="nav-menu" id="navMenu">
                    <ul class="nav-links">
                        <li><a href="<?php echo SITE_URL; ?>/index.php" class="<?php echo $current_page == 'index' ? 'active' : ''; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/profil.php" class="<?php echo $current_page == 'profil' ? 'active' : ''; ?>">Profil</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/divisi.php" class="<?php echo $current_page == 'divisi' ? 'active' : ''; ?>">Divisi</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/prestasi.php" class="<?php echo $current_page == 'prestasi' ? 'active' : ''; ?>">Prestasi</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/galeri.php" class="<?php echo $current_page == 'galeri' ? 'active' : ''; ?>">Galeri</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/berita.php" class="<?php echo $current_page == 'berita' ? 'active' : ''; ?>">Berita</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/kontak.php" class="<?php echo $current_page == 'kontak' ? 'active' : ''; ?>">Kontak</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pendaftaran.php" class="btn-join <?php echo $current_page == 'pendaftaran' ? 'active' : ''; ?>">Daftar</a></li>
                    </ul>
                </div>
                
                <div class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </nav>