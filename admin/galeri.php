<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Kelola Galeri';

$success = '';
$error = '';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $result = $conn->query("SELECT gambar FROM galeri WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['gambar']) {
            deleteImage($row['gambar']);
        }
    }
    
    if ($conn->query("DELETE FROM galeri WHERE id = $id")) {
        $success = 'Foto berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus foto.';
    }
}

// Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $judul = cleanInput($_POST['judul']);
    $deskripsi = cleanInput($_POST['deskripsi']);
    $kategori = cleanInput($_POST['kategori']);
    $tanggal = cleanInput($_POST['tanggal']);
    
    $gambar_path = '';
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadImage($_FILES['gambar'], 'galeri');
        if ($upload_result['success']) {
            $gambar_path = $upload_result['filename'];
            
            if ($id > 0) {
                $old = $conn->query("SELECT gambar FROM galeri WHERE id = $id")->fetch_assoc();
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
            $query = "UPDATE galeri SET judul='$judul', deskripsi='$deskripsi', kategori='$kategori', tanggal='$tanggal'";
            if ($gambar_path) {
                $query .= ", gambar='$gambar_path'";
            }
            $query .= " WHERE id=$id";
            $success_msg = 'Foto berhasil diupdate!';
        } else {
            if (empty($gambar_path)) {
                $error = 'Gambar wajib diupload!';
            } else {
                $query = "INSERT INTO galeri (judul, deskripsi, gambar, kategori, tanggal) VALUES ('$judul', '$deskripsi', '$gambar_path', '$kategori', '$tanggal')";
                $success_msg = 'Foto berhasil ditambahkan!';
            }
        }
        
        if (empty($error) && $conn->query($query)) {
            $success = $success_msg;
        } elseif (empty($error)) {
            $error = 'Gagal menyimpan foto: ' . $conn->error;
        }
    }
}

// Get for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM galeri WHERE id = $edit_id");
    if ($result && $result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

// Get all galeri
$query = "SELECT * FROM galeri ORDER BY tanggal DESC";
$result = $conn->query($query);

include 'includes/header.php';
?>

<div class="page-header d-flex justify-between align-center">
    <div>
        <h1>Kelola Galeri</h1>
        <p>Tambah, edit, dan hapus foto galeri</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('formSection').scrollIntoView({behavior: 'smooth'})">
        <i class="fas fa-plus"></i> Upload Foto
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

<!-- Gallery Grid -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-images"></i> Daftar Foto</h2>
    </div>
    <div class="card-body">
        <?php if ($result && $result->num_rows > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                <?php while ($row = $result->fetch_assoc()): ?>
                <div style="background: #f8f9fa; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <img src="../uploads/<?php echo htmlspecialchars($row['gambar']); ?>" 
                         style="width: 100%; height: 200px; object-fit: cover;">
                    <div style="padding: 15px;">
                        <h4 style="margin-bottom: 5px; font-size: 1rem;"><?php echo htmlspecialchars($row['judul']); ?></h4>
                        <p style="color: #666; font-size: 0.85rem; margin-bottom: 10px;">
                            <?php echo ucfirst(str_replace('_', ' ', $row['kategori'])); ?> | <?php echo formatTanggal($row['tanggal']); ?>
                        </p>
                        <div class="btn-group">
                            <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="text-center" style="color: #666;">Belum ada foto di galeri.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Form -->
<div class="card" id="formSection">
    <div class="card-header">
        <h2><i class="fas fa-upload"></i> <?php echo $edit_data ? 'Edit' : 'Upload'; ?> Foto</h2>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="judul">Judul Foto *</label>
                <input type="text" id="judul" name="judul" class="form-control" 
                       value="<?php echo $edit_data ? htmlspecialchars($edit_data['judul']) : ''; ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="gunung_hutan" <?php echo ($edit_data && $edit_data['kategori'] == 'gunung_hutan') ? 'selected' : ''; ?>>Gunung & Hutan</option>
                        <option value="rock_climbing" <?php echo ($edit_data && $edit_data['kategori'] == 'rock_climbing') ? 'selected' : ''; ?>>Rock Climbing</option>
                        <option value="caving" <?php echo ($edit_data && $edit_data['kategori'] == 'caving') ? 'selected' : ''; ?>>Caving</option>
                        <option value="lainnya" <?php echo ($edit_data && $edit_data['kategori'] == 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tanggal">Tanggal *</label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control" 
                           value="<?php echo $edit_data ? $edit_data['tanggal'] : date('Y-m-d'); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"><?php echo $edit_data ? htmlspecialchars($edit_data['deskripsi']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar <?php echo $edit_data ? '' : '*'; ?></label>
                <?php if ($edit_data && $edit_data['gambar']): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="../uploads/<?php echo htmlspecialchars($edit_data['gambar']); ?>" style="max-width: 300px; border-radius: 8px;">
                    </div>
                <?php endif; ?>
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*" <?php echo $edit_data ? '' : 'required'; ?>>
                <small style="color: #666;">Max 5MB. Format: JPG, PNG, GIF, WEBP</small>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <?php if ($edit_data): ?>
                    <a href="galeri.php" class="btn btn-warning">
                        <i class="fas fa-times"></i> Batal
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>