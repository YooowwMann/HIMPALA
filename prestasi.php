<?php
require_once 'includes/config.php';

$page_title = 'Prestasi';

// Get all achievements
$query = "SELECT * FROM prestasi ORDER BY tahun DESC, id DESC";
$result = $conn->query($query);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>Our Achievements</h1>
        <p>Celebrating our success and milestones in nature exploration (AHHH BINGUNGG)</p>
    </div>
</section>

<!-- Achievements Section -->
<section class="section">
    <div class="container">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="grid grid-3">
                <?php while ($prestasi = $result->fetch_assoc()): ?>
                <div class="card">
                    <?php if ($prestasi['gambar']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($prestasi['gambar']); ?>" alt="<?php echo htmlspecialchars($prestasi['judul']); ?>" class="card-img">
                    <?php else: ?>
                        <div class="card-img" style="background: linear-gradient(135deg, #FFD700, #FFA500); display: flex; align-items: center; justify-content: center; font-size: 5rem;">
                            🏆
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-content">
                        <div class="card-meta">
                            <span class="badge badge-primary"><?php echo $prestasi['tahun']; ?></span>
                            <span class="badge badge-secondary"><?php echo ucfirst($prestasi['tingkat']); ?></span>
                        </div>
                        <h3 class="card-title"><?php echo htmlspecialchars($prestasi['judul']); ?></h3>
                        <p class="card-text"><?php echo htmlspecialchars($prestasi['deskripsi']); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No achievements recorded yet. Stay tuned for our upcoming accomplishments!
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Stats Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Our Journey in Numbers</h2>
            <p>Statistics that showcase our dedication and growth
                (Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung)
            </p>
        </div>
        
        <div class="grid grid-2" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-trophy" style="font-size: 3rem; color: #FFD700; margin-bottom: 15px;"></i>
                    <h3 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 5px;">
                        <?php 
                        $count_query = $conn->query("SELECT COUNT(*) as total FROM prestasi");
                        $count = $count_query->fetch_assoc()['total'];
                        echo $count;
                        ?>
                    </h3>
                    <p style="color: var(--gray);">Total Achievements</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-mountain" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 5px;">-50</h3>
                    <p style="color: var(--gray);">Mountains Conquered</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-users" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 5px;">-200</h3>
                    <p style="color: var(--gray);">Active Members</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content" style="text-align: center;">
                    <i class="fas fa-calendar-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h3 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 5px;">29th</h3>
                    <p style="color: var(--gray);">Years of Excellence</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>