<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Dashboard';

// Get statistics
$stat_berita = $conn->query("SELECT COUNT(*) as total FROM berita")->fetch_assoc()['total'];
$stat_galeri = $conn->query("SELECT COUNT(*) as total FROM galeri")->fetch_assoc()['total'];
$stat_prestasi = $conn->query("SELECT COUNT(*) as total FROM prestasi")->fetch_assoc()['total'];
$stat_pendaftaran = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE status = 'pending'")->fetch_assoc()['total'];
$stat_kontak = $conn->query("SELECT COUNT(*) as total FROM kontak WHERE status = 'belum_dibaca'")->fetch_assoc()['total'];

// Get recent news
$query_berita = "SELECT * FROM berita ORDER BY created_at DESC LIMIT 5";
$recent_berita = $conn->query($query_berita);

// Get recent registrations
$query_pendaftaran = "SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC LIMIT 5";
$recent_pendaftaran = $conn->query($query_pendaftaran);

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?php echo $_SESSION['admin_username']; ?>! Here's what's happening today.</p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat_berita; ?></h3>
            <p>Total Berita</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat_galeri; ?></h3>
            <p>Total Galeri</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat_prestasi; ?></h3>
            <p>Total Prestasi</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stat_pendaftaran; ?></h3>
            <p>Pendaftar Baru</p>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-chart-line"></i> Quick Overview</h2>
    </div>
    <div class="card-body">
        <div class="stats-grid">
            <div>
                <h4 style="color: #666; margin-bottom: 10px;">Pesan Belum Dibaca</h4>
                <h2 style="color: var(--primary-color);"><?php echo $stat_kontak; ?></h2>
            </div>
            <div>
                <h4 style="color: #666; margin-bottom: 10px;">Pendaftaran Bulan Ini</h4>
                <h2 style="color: var(--primary-color);">
                    <?php 
                    $bulan_ini = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE MONTH(tanggal_daftar) = MONTH(CURRENT_DATE())")->fetch_assoc()['total'];
                    echo $bulan_ini;
                    ?>
                </h2>
            </div>
            <div>
                <h4 style="color: #666; margin-bottom: 10px;">Total Divisi</h4>
                <h2 style="color: var(--primary-color);">
                    <?php 
                    $total_divisi = $conn->query("SELECT COUNT(*) as total FROM divisi")->fetch_assoc()['total'];
                    echo $total_divisi;
                    ?>
                </h2>
            </div>
            <div>
                <h4 style="color: #666; margin-bottom: 10px;">Total Views Berita</h4>
                <h2 style="color: var(--primary-color);">
                    <?php 
                    $total_views = $conn->query("SELECT SUM(views) as total FROM berita")->fetch_assoc()['total'];
                    echo $total_views ?: 0;
                    ?>
                </h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent News -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-newspaper"></i> Recent News</h2>
        <a href="berita.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <?php if ($recent_berita && $recent_berita->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Views</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($berita = $recent_berita->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if ($berita['gambar']): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: #ddd; border-radius: 8px;"></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($berita['judul']); ?></td>
                            <td><?php echo date('d M Y', strtotime($berita['tanggal'])); ?></td>
                            <td><?php echo $berita['views']; ?></td>
                            <td>
                                <a href="../pages/berita.php?slug=<?php echo $berita['slug']; ?>" target="_blank" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center" style="color: #666;">No news articles yet.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Registrations -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user-plus"></i> Recent Registrations</h2>
        <a href="pendaftaran.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <?php if ($recent_pendaftaran && $recent_pendaftaran->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Fakultas</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($daftar = $recent_pendaftaran->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($daftar['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($daftar['nim']); ?></td>
                            <td><?php echo htmlspecialchars($daftar['fakultas']); ?></td>
                            <td><?php echo date('d M Y', strtotime($daftar['tanggal_daftar'])); ?></td>
                            <td>
                                <?php
                                $badge_class = '';
                                if ($daftar['status'] == 'pending') $badge_class = 'warning';
                                elseif ($daftar['status'] == 'diterima') $badge_class = 'success';
                                else $badge_class = 'danger';
                                ?>
                                <span class="badge badge-<?php echo $badge_class; ?>">
                                    <?php echo ucfirst($daftar['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center" style="color: #666;">No registrations yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>