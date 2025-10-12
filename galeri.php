<?php
require_once 'includes/config.php';

$page_title = 'Galeri';

// Filter by category
$kategori = isset($_GET['kategori']) ? cleanInput($_GET['kategori']) : 'all';

// Build query
$query = "SELECT * FROM galeri";
if ($kategori != 'all') {
    $query .= " WHERE kategori = '$kategori'";
}
$query .= " ORDER BY tanggal DESC";

$result = $conn->query($query);

// Get categories
$categories = [
    'all' => 'All Activities',
    'gunung_hutan' => 'Mountain & Forest',
    'rock_climbing' => 'Rock Climbing',
    'caving' => 'Caving',
    'lainnya' => 'Others'
];

include 'includes/header.php';
?>

<style>
.filter-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 40px;
}

.filter-btn {
    padding: 10px 20px;
    border: 2px solid var(--primary-color);
    background: white;
    color: var(--primary-color);
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary-color);
    color: white;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    cursor: pointer;
    aspect-ratio: 1;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover img {
    transform: scale(1.1);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

.gallery-overlay h4 {
    color: white;
    margin-bottom: 5px;
    font-size: 1.1rem;
}

.gallery-overlay p {
    color: #ddd;
    font-size: 0.9rem;
}

.image-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-modal.active {
    opacity: 1;
}

.image-modal img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}

.close-modal {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 40px;
    cursor: pointer;
    z-index: 10000;
}
</style>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>Gallery</h1>
        <p>Capturing moments from our adventures and expeditions
            (Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung.)
        </p>
    </div>
</section>

<!-- Gallery Section -->
<section class="section">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <?php foreach ($categories as $key => $label): ?>
                <a href="?kategori=<?php echo $key; ?>" 
                   class="filter-btn <?php echo ($kategori == $key) ? 'active' : ''; ?>">
                    <?php echo $label; ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Gallery Grid -->
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="gallery-grid">
                <?php while ($item = $result->fetch_assoc()): ?>
                <div class="gallery-item" onclick="openImageModal('uploads/<?php echo htmlspecialchars($item['gambar']); ?>')">
                    <img src="uploads/<?php echo htmlspecialchars($item['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($item['judul']); ?>"
                         loading="lazy">
                    <div class="gallery-overlay">
                        <h4><?php echo htmlspecialchars($item['judul']); ?></h4>
                        <p><?php echo formatTanggal($item['tanggal']); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No photos available for this category yet.
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>