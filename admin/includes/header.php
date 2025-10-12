<?php
if (!isset($conn)) {
    require_once '../includes/config.php';
}

requireLogin();

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Panel</title>
    <link rel="icon" href="<?php echo SITE_URL; ?>/assets/img/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/admin/assets/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="<?php echo SITE_URL; ?>/assets/img/Logo.png" alt="Logo">
                <h3>HIMPALA</h3>
            </div>
            
            <nav class="sidebar-nav">
                <a href="<?php echo SITE_URL; ?>/admin/index.php" class="nav-link <?php echo $current_page == 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/berita.php" class="nav-link <?php echo $current_page == 'berita' ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i> <span>Berita</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/galeri.php" class="nav-link <?php echo $current_page == 'galeri' ? 'active' : ''; ?>">
                    <i class="fas fa-images"></i> <span>Galeri</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/prestasi.php" class="nav-link <?php echo $current_page == 'prestasi' ? 'active' : ''; ?>">
                    <i class="fas fa-trophy"></i> <span>Prestasi</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/divisi.php" class="nav-link <?php echo $current_page == 'divisi' ? 'active' : ''; ?>">
                    <i class="fas fa-sitemap"></i> <span>Divisi</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/pendaftaran.php" class="nav-link <?php echo $current_page == 'pendaftaran' ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus"></i> <span>Pendaftaran</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/kontak.php" class="nav-link <?php echo $current_page == 'kontak' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> <span>Pesan Kontak</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="nav-link" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <header class="topbar">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="topbar-right">
                    <a href="<?php echo SITE_URL; ?>" target="_blank" class="btn-view-site">
                        <i class="fas fa-external-link-alt"></i> View Website
                    </a>
                    <div class="admin-profile">
                        <!-- <i class="fas fa-user-circle"></i> -->
                        <img src="<?php echo SITE_URL; ?>../assets/img/Logo.png" 
                             alt="News" 
                             style="width: 30px; height: 30px;">
                        <span><?php echo $_SESSION['admin_username']; ?></span>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <div class="content-area">