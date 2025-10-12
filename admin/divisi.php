<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Kelola Divisi';

$success = '';
$error = '';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $result = $conn->query("SELECT gambar FROM divisi WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['gambar']) {
            deleteImage($row['gambar']);
        }
    }
    
    if ($conn->query("DELETE FROM divisi WHERE id = $id")) {
        $success = 'Divisi berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus divisi.';
    }
}

// Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nama = cleanInput($_POST['nama']);
    $deskripsi = cleanInput($_POST['deskripsi']);
    $icon = cleanInput($_POST['icon']);
    $urutan = (int)$_POST['urutan'];
    
    $gambar_path = '';
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadImage($_FILES['gambar'], 'divisi');
        if ($upload_result['success']) {
            $gambar_path = $upload_result['filename'];
            
            if ($id > 0) {
                $old = $conn->query("SELECT gambar FROM divisi WHERE id = $id")->fetch_assoc();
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
            $query = "UPDATE divisi SET nama='$nama', deskripsi='$deskripsi', icon='$icon', urutan=$urutan";
            if ($gambar_path) {
                $query .= ", gambar='$gambar_path'";
            }
            $query .= " WHERE id=$id";
            $success_msg = 'Divisi berhasil diupdate!';
        } else {
            $query = "INSERT INTO divisi (nama, deskripsi, gambar, icon, urutan) VALUES ('$nama', '$deskripsi', '$gambar_path', '$icon', $urutan)";
            $success_msg = 'Divisi berhasil ditambahkan!';
        }
        
        if ($conn->query($query)) {
            $success = $success_msg;
        } else {
            $error = 'Gagal menyimpan divisi: ' . $conn->error;
        }
    }
}

// Get for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM divisi WHERE id = $edit_id");
    if ($result && $result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

// Get all divisi
$query = "SELECT * FROM divisi ORDER BY urutan ASC";
$result = $conn->query($query);

include 'includes/header.php';
?>

<div class="page-header d-flex justify-between align-center">
    <div>
        <h1>Kelola Divisi</h1>
        <p>Tambah, edit, dan hapus divisi</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('formSection').scrollIntoView({behavior: 'smooth'})">
        <i class="fas fa-plus"></i> Tambah Divisi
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
        <h2><i class="fas fa-sitemap"></i> Daftar Divisi</h2>
    </div>
    <div class="card-body">
        <?php if ($result && $result->num_rows > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Nama Divisi</th>
                            <th>Deskripsi</th>
                            <th>Urutan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="font-size: 2rem;"><?php echo $row['icon'] ?: '📁'; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                            <td><?php echo substr(htmlspecialchars($row['deskripsi']), 0, 100); ?>...</td>
                            <td><?php echo $row['urutan']; ?></td>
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
            <p class="text-center" style="color: #666;">Belum ada divisi.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Form -->
<div class="card" id="formSection">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> <?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Divisi</h2>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama Divisi *</label>
                    <input type="text" id="nama" name="nama" class="form-control" 
                           value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="icon">Icon (Emoji)</label>
                    <input type="text" id="icon" name="icon" class="form-control" 
                           value="<?php echo $edit_data ? htmlspecialchars($edit_data['icon']) : ''; ?>" 
                           placeholder="🏔️">
                    <small style="color: #666;">Contoh: 🏔️ 🧗 🕳️ 🚣 🏕️</small>
                </div>
            </div>
            
            <div class="form-group">
                <label for="urutan">Urutan Tampil *</label>
                <input type="number" id="urutan" name="urutan" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['urutan'] : 0; ?>" required>
                <small style="color: #666;">Urutan tampil di website (angka kecil muncul lebih dulu)</small>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi *</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" required><?php echo $edit_data ? htmlspecialchars($edit_data['deskripsi']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar Divisi</label>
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
                    <a href="divisi.php" class="btn btn-warning">
                        <i class="fas fa-times"></i> Batal
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>