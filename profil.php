<?php
require_once 'includes/config.php';

$page_title = 'Profil';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>About HIMPALA</h1>
        <p>Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.</p>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="section">
    <div class="container">
        <div class="grid grid-2">
            <div class="card">
                <div class="card-content">
                    <h3 class="card-title"><i class="fas fa-eye"></i> Our Vision</h3>
                    <p class="card-text" style="white-space: pre-line; line-height: 1.8;">
<?php echo htmlspecialchars(getPengaturan('visi')); ?>
                    </p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3 class="card-title"><i class="fas fa-bullseye"></i> Our Mission</h3>
                    <p class="card-text" style="white-space: pre-line; line-height: 1.8;">
<?php echo htmlspecialchars(getPengaturan('misi')); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Our History</h2>
            <p>The journey of HIMPALA through the years</p>
        </div>
        
        <div class="card">
            <div class="card-content">
                <p class="card-text" style="white-space: pre-line; line-height: 2; font-size: 1.05rem;">
<?php echo htmlspecialchars(getPengaturan('sejarah')); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Kode Etik Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Code of Ethics</h2>
            <p>Principles that guide our every adventure (PENGEN BELI TRUK)</p>
        </div>
        
        <div class="grid grid-3">
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-handshake" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 class="card-title">Respect</h3>
                    <p class="card-text">Kalem Mawonnn.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 class="card-title">Safety First</h3>
                    <p class="card-text">SLowww aaJaaaaa</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-recycle" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 class="card-title">Leave No Trace</h3>
                    <p class="card-text">Mapangleyyy.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-users" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 class="card-title">Teamwork</h3>
                    <p class="card-text">HIMPALA! AUMMMMMM.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-book-open" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 class="card-title">Continuous Learning</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-heart" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 class="card-title">Passion</h3>
                    <p class="card-text">PENDAKI FOMO.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Organisasi Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Organizational Structure</h2>
            <p>Leadership team that drives our mission forward</p>
        </div>
        
        <div class="card">
            <div class="card-content" style="text-align: center;">
                <img src="assets/img/Ali2.jpg" alt="Struktur Organisasi" style="max-width: 100%; height: auto; margin: 0 auto;" onerror="this.src='assets/img/placeholder.jpg'">
                <p class="mt-2" style="color: var(--gray); font-style: italic;">Organizational structure will be updated regularly</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>