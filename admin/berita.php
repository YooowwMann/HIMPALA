<?php
require_once '../includes/config.php';
requireLogin();

$page_title = 'Kelola Berita';

$success = '';
$error = '';

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get image to delete
    $result = $conn->query("SELECT gambar FROM berita WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['gambar']) {
            deleteImage($row['gambar']);
        }
    }
    
    if ($conn->query("DELETE FROM berita WHERE id = $id")) {
        $success = 'Berita berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus berita.';
    }
}

// Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $judul = cleanInput($_POST['judul']);
    $slug = createSlug($judul);
    $konten = cleanInput($_POST['konten']);
    $tanggal = cleanInput($_POST['tanggal']);
    
    $gambar_path = '';
    
    // Handle image upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_result = uploadImage($_FILES['gambar'], 'berita');
        if ($upload_result['success']) {
            $gambar_path = $upload_result['filename'];
            
            // Delete old image if editing
            if ($id > 0) {
                $old = $conn->query("SELECT gambar FROM berita WHERE id = $id")->fetch_assoc();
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
            // Update
            $query = "UPDATE berita SET judul='$judul', slug='$slug', konten='$konten', tanggal='$tanggal'";
            if ($gambar_path) {
                $query .= ", gambar='$gambar_path'";
            }
            $query .= " WHERE id=$id";
            $success_msg = 'Berita berhasil diupdate!';
        } else {
            // Insert
            $query = "INSERT INTO berita (judul, slug, konten, gambar, tanggal) VALUES ('$judul', '$slug', '$konten', '$gambar_path', '$tanggal')";
            $success_msg = 'Berita berhasil ditambahkan!';
        }
        
        if ($conn->query($query)) {
            $success = $success_msg;
        } else {
            $error = 'Gagal menyimpan berita: ' . $conn->error;
        }
    }
}

// Get for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM berita WHERE id = $edit_id");
    if ($result && $result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

// Get all berita
$query = "SELECT * FROM berita ORDER BY tanggal DESC";
$result = $conn->query($query);

include 'includes/header.php';
?>

<div class="page-header d-flex justify-between align-center">
    <div>
        <h1>Kelola Berita</h1>
        <p>Tambah, edit, dan hapus berita</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('formSection').scrollIntoView({behavior: 'smooth'})">
        <i class="fas fa-plus"></i> Tambah Berita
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
        <h2><i class="fas fa-list"></i> Daftar Berita</h2>
    </div>
    <div class="card-body">
        <?php if ($result && $result->num_rows > 0): ?>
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
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if ($row['gambar']): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($row['gambar']); ?>" alt="">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: #ddd; border-radius: 8px;"></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><?php echo formatTanggal($row['tanggal']); ?></td>
                            <td><?php echo $row['views']; ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../pages/berita.php?slug=<?php echo $row['slug']; ?>" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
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
            <p class="text-center" style="color: #666;">Belum ada berita.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Form -->
<div class="card" id="formSection">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> <?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Berita</h2>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="judul">Judul *</label>
                <input type="text" id="judul" name="judul" class="form-control" 
                       value="<?php echo $edit_data ? htmlspecialchars($edit_data['judul']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tanggal">Tanggal *</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control" 
                       value="<?php echo $edit_data ? $edit_data['tanggal'] : date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="konten">Konten *</label>
                <textarea id="konten" name="konten" class="form-control" rows="10" required><?php echo $edit_data ? htmlspecialchars($edit_data['konten']) : ''; ?></textarea>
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
                    <a href="berita.php" class="btn btn-warning">
                        <i class="fas fa-times"></i> Batal
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>