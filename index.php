<?php
require_once 'includes/config.php';

$page_title = 'Home';

// Get latest news
$query_berita = "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3";
$result_berita = $conn->query($query_berita);

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Ngga tau bingung, Ngga tau bingung</h1>
        <p><?php echo getPengaturan('site_tagline'); ?></p>
        <div style="display: flex; gap: 20px; justify-content: flex-start; margin-top: 30px;">
            <a href="profil.php" class="btn btn-primary">Learn More</a>
            <a href="pendaftaran.php" class="btn btn-secondary">Join Us</a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>About HIMAPALA</h2>
            <p>Ngga tau bingung, Ngga tau bingung</p>
        </div>
        
        <div class="grid grid-3">
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-mountain" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                    <h3 class="card-title">Adventure</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-users" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                    <h3 class="card-title">Community</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-leaf" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                    <h3 class="card-title">Conservation</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<?php if ($result_berita && $result_berita->num_rows > 0): ?>
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Latest News</h2>
            <p>Stay updated with our recent activities and announcements</p>
        </div>
        
        <div class="grid grid-3">
            <?php while ($berita = $result_berita->fetch_assoc()): ?>
            <div class="card">
                <?php if ($berita['gambar']): ?>
                    <img src="uploads/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>" class="card-img">
                <?php else: ?>
                    <img src="assets/img/placeholder.jpg" alt="News" class="card-img">
                <?php endif; ?>
                
                <div class="card-content">
                    <div class="card-meta">
                        <span><i class="far fa-calendar"></i> <?php echo formatTanggal($berita['tanggal']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo $berita['views']; ?> views</span>
                    </div>
                    <h3 class="card-title"><?php echo htmlspecialchars($berita['judul']); ?></h3>
                    <p class="card-text"><?php echo substr(strip_tags($berita['konten']), 0, 150); ?>...</p>
                    <a href="pages/berita.php?slug=<?php echo $berita['slug']; ?>" class="btn btn-primary" style="display: inline-block; padding: 10px 20px; font-size: 0.9rem;">Read More</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <div class="text-center mt-3">
            <a href="berita.php" class="btn btn-primary">View All News</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 20px; color: white;">Ready to Join the Adventure?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.
        </p>
        <a href="pendaftaran.php" class="btn" style="background: white; color: var(--primary-color);">Register Now</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>