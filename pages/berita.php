<?php
require_once '../includes/config.php';

// Get slug from URL
$slug = isset($_GET['slug']) ? cleanInput($_GET['slug']) : '';

if (empty($slug)) {
    redirect(SITE_URL . '/berita.php');
}

// Get news detail
$query = "SELECT * FROM berita WHERE slug = '$slug'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    redirect(SITE_URL . '/berita.php');
}

$berita = $result->fetch_assoc();

// Update views
$conn->query("UPDATE berita SET views = views + 1 WHERE id = " . $berita['id']);

$page_title = $berita['judul'];

include '../includes/header.php';
?>

<style>
.news-detail {
    max-width: 900px;
    margin: 0 auto;
}

.news-header {
    margin-bottom: 30px;
}

.news-title {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 20px;
    line-height: 1.3;
}

.news-meta {
    display: flex;
    gap: 30px;
    color: var(--gray);
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.news-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 30px;
}

.news-content {
    font-size: 1.1rem;
    line-height: 1.9;
    color: var(--dark-color);
}

.news-content p {
    margin-bottom: 20px;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: var(--primary-color);
    color: white;
    border-radius: 25px;
    margin-top: 40px;
    transition: all 0.3s ease;
}

.back-button:hover {
    background: var(--secondary-color);
    transform: translateX(-5px);
}

.related-news {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 2px solid #eee;
}
</style>

<!-- News Detail Section -->
<section class="section">
    <div class="container">
        <div class="news-detail">
            <div class="news-header">
                <h1 class="news-title"><?php echo htmlspecialchars($berita['judul']); ?></h1>
                
                <div class="news-meta">
                    <span><i class="far fa-calendar"></i> <?php echo formatTanggal($berita['tanggal']); ?></span>
                    <span><i class="far fa-eye"></i> <?php echo $berita['views']; ?> views</span>
                    <span><i class="far fa-clock"></i> <?php echo ceil(str_word_count(strip_tags($berita['konten'])) / 200); ?> min read</span>
                </div>
            </div>
            
            <?php if ($berita['gambar']): ?>
                <img src="../uploads/<?php echo htmlspecialchars($berita['gambar']); ?>" 
                     alt="<?php echo htmlspecialchars($berita['judul']); ?>" 
                     class="news-image">
            <?php endif; ?>
            
            <div class="news-content">
                <?php echo nl2br(htmlspecialchars($berita['konten'])); ?>
            </div>
            
            <a href="../berita.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to News
            </a>
            
            <!-- Related News -->
            <div class="related-news">
                <h2 style="color: var(--primary-color); margin-bottom: 30px;">Related Articles</h2>
                
                <?php
                $related_query = "SELECT * FROM berita WHERE id != " . $berita['id'] . " ORDER BY tanggal DESC LIMIT 3";
                $related_result = $conn->query($related_query);
                
                if ($related_result && $related_result->num_rows > 0):
                ?>
                    <div class="grid grid-3">
                        <?php while ($related = $related_result->fetch_assoc()): ?>
                        <div class="card">
                            <?php if ($related['gambar']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($related['gambar']); ?>" 
                                     alt="<?php echo htmlspecialchars($related['judul']); ?>" 
                                     class="card-img">
                            <?php endif; ?>
                            
                            <div class="card-content">
                                <h3 class="card-title" style="font-size: 1.1rem;">
                                    <?php echo htmlspecialchars($related['judul']); ?>
                                </h3>
                                <p class="card-text" style="font-size: 0.95rem;">
                                    <?php echo substr(strip_tags($related['konten']), 0, 100); ?>...
                                </p>
                                <a href="berita.php?slug=<?php echo $related['slug']; ?>" 
                                   class="btn btn-primary" 
                                   style="display: inline-block; padding: 8px 15px; font-size: 0.85rem;">
                                    Read More
                                </a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>