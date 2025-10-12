<?php
require_once 'includes/config.php';

$page_title = 'Berita';

// Pagination
$items_per_page = 9;
$page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page_num - 1) * $items_per_page;

// Get total items
$count_query = $conn->query("SELECT COUNT(*) as total FROM berita");
$total_items = $count_query->fetch_assoc()['total'];
$total_pages = ceil($total_items / $items_per_page);

// Get news
$query = "SELECT * FROM berita ORDER BY tanggal DESC LIMIT $offset, $items_per_page";
$result = $conn->query($query);

include 'includes/header.php';
?>

<style>
.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 40px;
}

.pagination a {
    padding: 10px 15px;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
    border-radius: 5px;
    transition: all 0.3s ease;
}

.pagination a:hover,
.pagination a.active {
    background: var(--primary-color);
    color: white;
}
</style>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>News & Activities</h1>
        <p>Stay updated with our latest news, events, and adventures 
            (Ngga tau bingung, Ngga tau bingung, Ngga tau bingung, Ngga tau bingung)
        </p>
    </div>
</section>

<!-- News Section -->
<section class="section">
    <div class="container">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="grid grid-3">
                <?php while ($berita = $result->fetch_assoc()): ?>
                <div class="card">
                    <?php if ($berita['gambar']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($berita['gambar']); ?>" 
                             alt="<?php echo htmlspecialchars($berita['judul']); ?>" 
                             class="card-img">
                    <?php else: ?>
                        <img src="assets/img/placeholder.jpg" alt="News" class="card-img">
                    <?php endif; ?>
                    
                    <div class="card-content">
                        <div class="card-meta">
                            <span><i class="far fa-calendar"></i> <?php echo formatTanggal($berita['tanggal']); ?></span>
                            <span><i class="far fa-eye"></i> <?php echo $berita['views']; ?></span>
                        </div>
                        <h3 class="card-title"><?php echo htmlspecialchars($berita['judul']); ?></h3>
                        <p class="card-text">
                            <?php echo substr(strip_tags($berita['konten']), 0, 150); ?>...
                        </p>
                        <a href="pages/berita.php?slug=<?php echo $berita['slug']; ?>" 
                           class="btn btn-primary" 
                           style="display: inline-block; padding: 10px 20px; font-size: 0.9rem;">
                            Read More
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page_num > 1): ?>
                        <a href="?page=<?php echo $page_num - 1; ?>">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page_num || $i == 1 || $i == $total_pages || abs($i - $page_num) <= 2): ?>
                            <a href="?page=<?php echo $i; ?>" 
                               class="<?php echo ($i == $page_num) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php elseif (abs($i - $page_num) == 3): ?>
                            <span style="padding: 10px;">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page_num < $total_pages): ?>
                        <a href="?page=<?php echo $page_num + 1; ?>">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No news articles available yet.
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>