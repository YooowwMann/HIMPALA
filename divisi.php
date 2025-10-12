<?php
require_once 'includes/config.php';

$page_title = 'Divisi';

// Get all divisions
$query = "SELECT * FROM divisi ORDER BY urutan ASC";
$result = $conn->query($query);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>Our Divisions</h1>
        <p>Explore various nature adventure activities through our specialized divisions(AHHH BINGUNGG)</p>
    </div>
</section>

<!-- Divisions Section -->
<section class="section">
    <div class="container">
        <div class="grid grid-3">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($divisi = $result->fetch_assoc()): ?>
                <div class="card">
                    <?php if ($divisi['gambar']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($divisi['gambar']); ?>" alt="<?php echo htmlspecialchars($divisi['nama']); ?>" class="card-img">
                    <?php else: ?>
                        <div class="card-img" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; font-size: 5rem;">
                            <?php echo $divisi['icon'] ?: '🏔️'; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-content">
                        <h3 class="card-title"><?php echo htmlspecialchars($divisi['nama']); ?></h3>
                        <p class="card-text"><?php echo htmlspecialchars($divisi['deskripsi']); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No divisions available at the moment.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Join Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Why Join Our Divisions?</h2>
            <p>Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.
            </p>
        </div>
        
        <div class="grid grid-2">
            <div class="card">
                <div class="card-content">
                    <h3 class="card-title"><i class="fas fa-graduation-cap"></i> Professional Training</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3 class="card-title"><i class="fas fa-tools"></i> Quality Equipment</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3 class="card-title"><i class="fas fa-map-marked-alt"></i> Amazing Expeditions</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <h3 class="card-title"><i class="fas fa-certificate"></i> Certifications</h3>
                    <p class="card-text">Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 20px; color: white;">Find Your Passion</h2>
        <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Choose a division that matches your interests and start your adventure journey with us today (Auhhh Bingung).
        </p>
        <a href="pendaftaran.php" class="btn" style="background: white; color: var(--primary-color);">Join Now</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>