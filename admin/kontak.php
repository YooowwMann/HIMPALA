<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Kelola Pesan Kontak';

$success = '';
$error = '';

// Mark as read
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    if ($conn->query("UPDATE kontak SET status='dibaca' WHERE id=$id")) {
        $success = 'Pesan ditandai sudah dibaca!';
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($conn->query("DELETE FROM kontak WHERE id = $id")) {
        $success = 'Pesan berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus pesan.';
    }
}

// Filter
$filter_status = isset($_GET['filter']) ? cleanInput($_GET['filter']) : 'all';

// Get all messages
$query = "SELECT * FROM kontak";
if ($filter_status != 'all') {
    $query .= " WHERE status = '$filter_status'";
}
$query .= " ORDER BY created_at DESC";
$result = $conn->query($query);

// Get for detail
$detail_data = null;
if (isset($_GET['detail'])) {
    $detail_id = (int)$_GET['detail'];
    $result_detail = $conn->query("SELECT * FROM kontak WHERE id = $detail_id");
    if ($result_detail && $result_detail->num_rows > 0) {
        $detail_data = $result_detail->fetch_assoc();
        // Auto mark as read when viewed
        $conn->query("UPDATE kontak SET status='dibaca' WHERE id = $detail_id");
    }
}

include 'includes/header.php';
?>

<style>
.message-preview {
    max-width: 300px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.unread-row {
    background: #f0f8ff !important;
    font-weight: 600;
}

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

.message-meta {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.message-body {
    background: white;
    border: 1px solid #eee;
    padding: 20px;
    border-radius: 8px;
    white-space: pre-line;
    line-height: 1.8;
}
</style>

<div class="page-header">
    <h1>Kelola Pesan Kontak</h1>
    <p>Kelola pesan masuk dari pengunjung</p>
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
                Semua Pesan
            </a>
            <a href="?filter=belum_dibaca" class="btn btn-<?php echo $filter_status == 'belum_dibaca' ? 'warning' : 'secondary'; ?> btn-sm">
                Belum Dibaca
            </a>
            <a href="?filter=dibaca" class="btn btn-<?php echo $filter_status == 'dibaca' ? 'info' : 'secondary'; ?> btn-sm">
                Sudah Dibaca
            </a>
        </div>
    </div>
</div>

<!-- List -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-envelope"></i> Inbox</h2>
    </div>
    <div class="card-body">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="<?php echo $row['status'] == 'belum_dibaca' ? 'unread-row' : ''; ?>">
                            <td>
                                <?php if ($row['status'] == 'belum_dibaca'): ?>
                                    <span class="badge badge-warning">New</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Read</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['subjek']); ?></td>
                            <td>
                                <div class="message-preview">
                                    <?php echo htmlspecialchars($row['pesan']); ?>
                                </div>
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="?detail=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($row['status'] == 'belum_dibaca'): ?>
                                    <a href="?mark_read=<?php echo $row['id']; ?>&filter=<?php echo $filter_status; ?>" 
                                       class="btn btn-success btn-sm" title="Tandai Dibaca">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="mailto:<?php echo $row['email']; ?>" class="btn btn-primary btn-sm" title="Balas via Email">
                                        <i class="fas fa-reply"></i>
                                    </a>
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
            <p class="text-center" style="color: #666;">Belum ada pesan.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Detail Modal -->
<?php if ($detail_data): ?>
<div class="detail-modal" onclick="if(event.target === this) window.location.href='kontak.php?filter=<?php echo $filter_status; ?>'">
    <div class="detail-content">
        <div class="detail-header">
            <h2>Detail Pesan</h2>
            <a href="kontak.php?filter=<?php echo $filter_status; ?>" style="font-size: 1.5rem; color: #999;">&times;</a>
        </div>
        
        <div class="message-meta">
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 10px; margin-bottom: 10px;">
                <div style="font-weight: 600; color: #666;">Dari:</div>
                <div><?php echo htmlspecialchars($detail_data['nama']); ?></div>
            </div>
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 10px; margin-bottom: 10px;">
                <div style="font-weight: 600; color: #666;">Email:</div>
                <div><a href="mailto:<?php echo $detail_data['email']; ?>"><?php echo htmlspecialchars($detail_data['email']); ?></a></div>
            </div>
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 10px; margin-bottom: 10px;">
                <div style="font-weight: 600; color: #666;">Subjek:</div>
                <div><?php echo htmlspecialchars($detail_data['subjek']); ?></div>
            </div>
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 10px;">
                <div style="font-weight: 600; color: #666;">Tanggal:</div>
                <div><?php echo date('d F Y H:i', strtotime($detail_data['created_at'])); ?></div>
            </div>
        </div>
        
        <h3 style="margin-bottom: 15px; color: var(--dark-color);">Isi Pesan:</h3>
        <div class="message-body">
            <?php echo htmlspecialchars($detail_data['pesan']); ?>
        </div>
        
        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <a href="mailto:<?php echo $detail_data['email']; ?>" class="btn btn-primary">
                <i class="fas fa-reply"></i> Balas via Email
            </a>
            <a href="kontak.php?filter=<?php echo $filter_status; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>