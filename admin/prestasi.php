<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Kelola Prestasi';

$success = '';
$error = '';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $result = $conn->query("SELECT gambar FROM prestasi WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['gambar']) {
            deleteImage($row['gambar']);
        }
    }
    
    if ($conn->query("DELETE FROM prestasi WHERE id = $id")) {
        $success = 'Prestasi berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus prestasi.';
    }
}

// Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $judul = cleanInput($_POST['judul']);
    $deskripsi = cleanInput($_POST['deskripsi']);
    $tahun = cleanInput($_POST['tahun']);
    $tingkat = cleanInput($_POST['tingkat']);
    
    $gambar_path = '';
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadImage($_FILES['gambar'], 'prestasi');
        if ($upload_result['success']) {
            $gambar_path = $upload_result['filename'];
            
            if ($id > 0) {
                $old = $conn->query("SELECT gambar FROM prestasi WHERE id = $id")->fetch_assoc();
                if ($old && $old['gambar']) {
                    deleteImage($old['gambar']);
                }
            }
        } else {
            $error = $upload_result['message'];
        }
    }
    
    if (empty($error)) {
        if ($id > 0) {
            $query = "UPDATE prestasi SET judul='$judul', deskripsi='$deskripsi', tahun='$tahun', tingkat='$tingkat'";
            if ($gambar_path) {
                $query .= ", gambar='$gambar_path'";
            }
            $query .= " WHERE id=$id";
            $success_msg = 'Prestasi berhasil diupdate!';
        } else {
            $query = "INSERT INTO prestasi (judul, deskripsi, gambar, tahun, tingkat) VALUES ('$judul', '$deskripsi', '$gambar_path', '$tahun', '$tingkat')";
            $success_msg = 'Prestasi berhasil ditambahkan!';
        }
        
        if ($conn->query($query)) {
            $success = $success_msg;
        } else {
            $error = 'Gagal menyimpan prestasi: ' . $conn->error;
        }
    }
}

// Get for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM prestasi WHERE id = $edit_id");
    if ($result && $result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

// Get all prestasi
$query = "SELECT * FROM prestasi ORDER BY tahun DESC, id DESC";
$result = $conn->query($query);

include 'includes/header.php';
?>

<div class="page-header d-flex justify-between align-center">
    <div>
        <h1>Kelola Prestasi</h1>
        <p>Tambah, edit, dan hapus prestasi</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('formSection').scrollIntoView({behavior: 'smooth'})">
        <i class="fas fa-plus"></i> Tambah Prestasi
    </button>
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

<!-- List -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-trophy"></i> Daftar Prestasi</h2>
    </div>
    <div class="card-body">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Tahun</th>
                            <th>Tingkat</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if ($row['gambar']): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($row['gambar']); ?>" alt="">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #FFD700, #FFA500); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">🏆</div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><?php echo $row['tahun']; ?></td>
                            <td>
                                <span class="badge badge-info"><?php echo ucfirst($row['tingkat']); ?></span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">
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
            <p class="text-center" style="color: #666;">Belum ada prestasi.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Form -->
<div class="card" id="formSection">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> <?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Prestasi</h2>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="judul">Judul Prestasi *</label>
                <input type="text" id="judul" name="judul" class="form-control" 
                       value="<?php echo $edit_data ? htmlspecialchars($edit_data['judul']) : ''; ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tahun">Tahun *</label>
                    <input type="number" id="tahun" name="tahun" class="form-control" 
                           min="1980" max="<?php echo date('Y'); ?>"
                           value="<?php echo $edit_data ? $edit_data['tahun'] : date('Y'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="tingkat">Tingkat *</label>
                    <select id="tingkat" name="tingkat" class="form-control" required>
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="lokal" <?php echo ($edit_data && $edit_data['tingkat'] == 'lokal') ? 'selected' : ''; ?>>Lokal</option>
                        <option value="regional" <?php echo ($edit_data && $edit_data['tingkat'] == 'regional') ? 'selected' : ''; ?>>Regional</option>
                        <option value="nasional" <?php echo ($edit_data && $edit_data['tingkat'] == 'nasional') ? 'selected' : ''; ?>>Nasional</option>
                        <option value="internasional" <?php echo ($edit_data && $edit_data['tingkat'] == 'internasional') ? 'selected' : ''; ?>>Internasional</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi *</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required><?php echo $edit_data ? htmlspecialchars($edit_data['deskripsi']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar</label>
                <?php if ($edit_data && $edit_data['gambar']): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="../uploads/<?php echo htmlspecialchars($edit_data['gambar']); ?>" style="max-width: 200px; border-radius: 8px;">
                    </div>
                <?php endif; ?>
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                <small style="color: #666;">Max 5MB. Format: JPG, PNG, GIF, WEBP</small>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <?php if ($edit_data): ?>
                    <a href="prestasi.php" class="btn btn-warning">
                        <i class="fas fa-times"></i> Batal
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>