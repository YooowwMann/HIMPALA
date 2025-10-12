<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Kelola Pendaftaran';

$success = '';
$error = '';

// Update status
if (isset($_GET['update_status'])) {
    $id = (int)$_GET['update_status'];
    $status = cleanInput($_GET['status']);
    
    if (in_array($status, ['pending', 'diterima', 'ditolak'])) {
        if ($conn->query("UPDATE pendaftaran SET status='$status' WHERE id=$id")) {
            $success = 'Status berhasil diupdate!';
        } else {
            $error = 'Gagal update status.';
        }
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM pendaftaran WHERE id = $id")) {
        $success = 'Data pendaftaran berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus data.';
    }
}

// Filter
$filter_status = isset($_GET['filter']) ? cleanInput($_GET['filter']) : 'all';

// Get all pendaftaran
$query = "SELECT * FROM pendaftaran";
if ($filter_status != 'all') {
    $query .= " WHERE status = '$filter_status'";
}
$query .= " ORDER BY tanggal_daftar DESC";
$result = $conn->query($query);

// Get for detail
$detail_data = null;
if (isset($_GET['detail'])) {
    $detail_id = (int)$_GET['detail'];
    $result_detail = $conn->query("SELECT * FROM pendaftaran WHERE id = $detail_id");
    if ($result_detail && $result_detail->num_rows > 0) {
        $detail_data = $result_detail->fetch_assoc();
    }
}

include 'includes/header.php';
?>

<style>
.detail-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.detail-content {
    background: white;
    border-radius: 15px;
    max-width: 700px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    padding: 30px;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #eee;
}

.detail-row {
    display: grid;
    grid-template-columns: 150px 1fr;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.detail-label {
    font-weight: 600;
    color: #666;
}
</style>

<div class="page-header">
    <h1>Kelola Pendaftaran</h1>
    <p>Kelola data pendaftar anggota baru</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="?filter=all" class="btn btn-<?php echo $filter_status == 'all' ? 'primary' : 'secondary'; ?> btn-sm">
                Semua
            </a>
            <a href="?filter=pending" class="btn btn-<?php echo $filter_status == 'pending' ? 'warning' : 'secondary'; ?> btn-sm">
                Pending
            </a>
            <a href="?filter=diterima" class="btn btn-<?php echo $filter_status == 'diterima' ? 'success' : 'secondary'; ?> btn-sm">
                Diterima
            </a>
            <a href="?filter=ditolak" class="btn btn-<?php echo $filter_status == 'ditolak' ? 'danger' : 'secondary'; ?> btn-sm">
                Ditolak
            </a>
        </div>
    </div>
</div>

<!-- List -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user-plus"></i> Daftar Pendaftar</h2>
    </div>
    <div class="card-body">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Fakultas</th>
                            <th>Divisi Minat</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td><?php echo htmlspecialchars($row['fakultas']); ?></td>
                            <td><?php echo htmlspecialchars($row['divisi_minat']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                            <td>
                                <?php
                                $badge_class = '';
                                if ($row['status'] == 'pending') $badge_class = 'warning';
                                elseif ($row['status'] == 'diterima') $badge_class = 'success';
                                else $badge_class = 'danger';
                                ?>
                                <span class="badge badge-<?php echo $badge_class; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="?detail=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($row['status'] != 'diterima'): ?>
                                    <a href="?update_status=<?php echo $row['id']; ?>&status=diterima&filter=<?php echo $filter_status; ?>" 
                                       class="btn btn-success btn-sm" title="Terima">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($row['status'] != 'ditolak'): ?>
                                    <a href="?update_status=<?php echo $row['id']; ?>&status=ditolak&filter=<?php echo $filter_status; ?>" 
                                       class="btn btn-warning btn-sm" title="Tolak">
                                        <i class="fas fa-times"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="?delete=<?php echo $row['id']; ?>&filter=<?php echo $filter_status; ?>" 
                                       class="btn btn-danger btn-sm" onclick="return confirmDelete()">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center" style="color: #666;">Belum ada pendaftar.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Detail Modal -->
<?php if ($detail_data): ?>
<div class="detail-modal" onclick="if(event.target === this) window.location.href='pendaftaran.php?filter=<?php echo $filter_status; ?>'">
    <div class="detail-content">
        <div class="detail-header">
            <h2>Detail Pendaftar</h2>
            <a href="pendaftaran.php?filter=<?php echo $filter_status; ?>" style="font-size: 1.5rem; color: #999;">&times;</a>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Nama Lengkap:</div>
            <div><?php echo htmlspecialchars($detail_data['nama_lengkap']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">NIM:</div>
            <div><?php echo htmlspecialchars($detail_data['nim']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Fakultas:</div>
            <div><?php echo htmlspecialchars($detail_data['fakultas']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Jurusan:</div>
            <div><?php echo htmlspecialchars($detail_data['jurusan']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Angkatan:</div>
            <div><?php echo $detail_data['angkatan']; ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Email:</div>
            <div><a href="mailto:<?php echo $detail_data['email']; ?>"><?php echo htmlspecialchars($detail_data['email']); ?></a></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">No. HP:</div>
            <div><a href="tel:<?php echo $detail_data['no_hp']; ?>"><?php echo htmlspecialchars($detail_data['no_hp']); ?></a></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Divisi Minat:</div>
            <div><?php echo htmlspecialchars($detail_data['divisi_minat']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Alasan Bergabung:</div>
            <div style="white-space: pre-line;"><?php echo htmlspecialchars($detail_data['alasan']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Pengalaman:</div>
            <div style="white-space: pre-line;"><?php echo htmlspecialchars($detail_data['pengalaman']); ?></div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Status:</div>
            <div>
                <?php
                $badge_class = '';
                if ($detail_data['status'] == 'pending') $badge_class = 'warning';
                elseif ($detail_data['status'] == 'diterima') $badge_class = 'success';
                else $badge_class = 'danger';
                ?>
                <span class="badge badge-<?php echo $badge_class; ?>">
                    <?php echo ucfirst($detail_data['status']); ?>
                </span>
            </div>
        </div>
        
        <div class="detail-row">
            <div class="detail-label">Tanggal Daftar:</div>
            <div><?php echo date('d F Y H:i', strtotime($detail_data['tanggal_daftar'])); ?></div>
        </div>
        
        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <?php if ($detail_data['status'] != 'diterima'): ?>
            <a href="?update_status=<?php echo $detail_data['id']; ?>&status=diterima&filter=<?php echo $filter_status; ?>" 
               class="btn btn-success">
                <i class="fas fa-check"></i> Terima
            </a>
            <?php endif; ?>
            
            <?php if ($detail_data['status'] != 'ditolak'): ?>
            <a href="?update_status=<?php echo $detail_data['id']; ?>&status=ditolak&filter=<?php echo $filter_status; ?>" 
               class="btn btn-warning">
                <i class="fas fa-times"></i> Tolak
            </a>
            <?php endif; ?>
            
            <a href="pendaftaran.php?filter=<?php echo $filter_status; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>