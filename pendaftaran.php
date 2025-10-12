<?php
require_once 'includes/config.php';

$page_title = 'Pendaftaran';

$success = '';
$error = '';

// Get divisions for dropdown
$query_divisi = "SELECT * FROM divisi ORDER BY urutan ASC";
$result_divisi = $conn->query($query_divisi);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = cleanInput($_POST['nama_lengkap']);
    $nim = cleanInput($_POST['nim']);
    $fakultas = cleanInput($_POST['fakultas']);
    $jurusan = cleanInput($_POST['jurusan']);
    $angkatan = cleanInput($_POST['angkatan']);
    $email = cleanInput($_POST['email']);
    $no_hp = cleanInput($_POST['no_hp']);
    $divisi_minat = cleanInput($_POST['divisi_minat']);
    $alasan = cleanInput($_POST['alasan']);
    $pengalaman = cleanInput($_POST['pengalaman']);
    
    // Validation
    if (empty($nama_lengkap) || empty($nim) || empty($fakultas) || empty($jurusan) || 
        empty($angkatan) || empty($email) || empty($no_hp) || empty($alasan)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $query = "INSERT INTO pendaftaran (nama_lengkap, nim, fakultas, jurusan, angkatan, email, no_hp, divisi_minat, alasan, pengalaman) 
                  VALUES ('$nama_lengkap', '$nim', '$fakultas', '$jurusan', '$angkatan', '$email', '$no_hp', '$divisi_minat', '$alasan', '$pengalaman')";
        
        if ($conn->query($query)) {
            $success = 'Registration successful! We will review your application and contact you soon.';
            $_POST = array(); // Clear form
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<style>
.registration-info {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 40px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.registration-info h3 {
    margin-bottom: 20px;
    color: white;
}

.registration-info ul {
    list-style: none;
    padding: 0;
}

.registration-info ul li {
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.registration-info ul li i {
    margin-right: 10px;
    color: #FFD700;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>Join HIMPALA</h1>
        <p>Start your adventure journey with us today MAPANGLEY</p>
    </div>
</section>

<!-- Registration Section -->
<section class="section">
    <div class="container">
        <!-- Info Box -->
        <div class="registration-info">
            <h3><i class="fas fa-info-circle"></i> Registration Requirements</h3>
            <ul>
                <li><i class="fas fa-check"></i> Active Student at Esa Unggul University</li>
                <li><i class="fas fa-check"></i> Responsible for nature and outdoor activities</li>
                <li><i class="fas fa-check"></i> Willing to commit to training and activities</li>
                <li><i class="fas fa-check"></i> Good physical and mental health</li>
                <li><i class="fas fa-check"></i> Able to work with a team</li>
            </ul>
        </div>
        
        <div class="grid grid-2">
            <!-- Form -->
            <div>
                <div class="section-header" style="text-align: left; margin-bottom: 30px;">
                    <h2>Registration Form</h2>
                    <p>Fill out the form below to join HIMPALA</p>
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
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama_lengkap">Full Name *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" 
                               value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nim">Student ID (NIM) *</label>
                            <input type="text" id="nim" name="nim" class="form-control" 
                                   value="<?php echo isset($_POST['nim']) ? htmlspecialchars($_POST['nim']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="angkatan">Year *</label>
                            <input type="number" id="angkatan" name="angkatan" class="form-control" 
                                   min="2015" max="<?php echo date('Y'); ?>"
                                   value="<?php echo isset($_POST['angkatan']) ? htmlspecialchars($_POST['angkatan']) : ''; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fakultas">Faculty *</label>
                            <input type="text" id="fakultas" name="fakultas" class="form-control" 
                                   value="<?php echo isset($_POST['fakultas']) ? htmlspecialchars($_POST['fakultas']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="jurusan">Major *</label>
                            <input type="text" id="jurusan" name="jurusan" class="form-control" 
                                   value="<?php echo isset($_POST['jurusan']) ? htmlspecialchars($_POST['jurusan']) : ''; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="no_hp">Phone Number *</label>
                            <input type="tel" id="no_hp" name="no_hp" class="form-control" 
                                   value="<?php echo isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : ''; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="divisi_minat">Division of Interest</label>
                        <select id="divisi_minat" name="divisi_minat" class="form-control">
                            <option value="">-- Select Division --</option>
                            <?php 
                            $result_divisi->data_seek(0);
                            while ($divisi = $result_divisi->fetch_assoc()): 
                            ?>
                                <option value="<?php echo htmlspecialchars($divisi['nama']); ?>"
                                        <?php echo (isset($_POST['divisi_minat']) && $_POST['divisi_minat'] == $divisi['nama']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($divisi['nama']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="alasan">Why do you want to join HIMPALA? *</label>
                        <textarea id="alasan" name="alasan" class="form-control" rows="4" required><?php echo isset($_POST['alasan']) ? htmlspecialchars($_POST['alasan']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="pengalaman">Previous Outdoor Experience (Optional)</label>
                        <textarea id="pengalaman" name="pengalaman" class="form-control" rows="3"><?php echo isset($_POST['pengalaman']) ? htmlspecialchars($_POST['pengalaman']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Submit Registration
                    </button>
                </form>
            </div>
            
            <!-- Why Join -->
            <div>
                <div class="section-header" style="text-align: left; margin-bottom: 30px;">
                    <h2>Why Join Us?</h2>
                    <p>Benefits you'll get as a HIMPALA member (MAPANGLEY)</p>
                </div>
                
                <div class="card mb-2">
                    <div class="card-content">
                        <h4 style="color: var(--primary-color); margin-bottom: 10px;">
                            <i class="fas fa-graduation-cap"></i> Skills Development
                        </h4>
                        <p>Learn valuable outdoor skills including navigation, first aid, technical climbing, and survival techniques from certified instructors.</p>
                    </div>
                </div>
                
                <div class="card mb-2">
                    <div class="card-content">
                        <h4 style="color: var(--primary-color); margin-bottom: 10px;">
                            <i class="fas fa-users"></i> Amazing Community
                        </h4>
                        <p>Join a supportive community of nature enthusiasts who share your passion for adventure and environmental conservation.</p>
                    </div>
                </div>
                
                <div class="card mb-2">
                    <div class="card-content">
                        <h4 style="color: var(--primary-color); margin-bottom: 10px;">
                            <i class="fas fa-mountain"></i> Epic Adventures
                        </h4>
                        <p>Experience thrilling expeditions to mountains, caves, and forests across the country.</p>
                    </div>
                </div>
                
                <div class="card mb-2">
                    <div class="card-content">
                        <h4 style="color: var(--primary-color); margin-bottom: 10px;">
                            <i class="fas fa-certificate"></i> Certifications
                        </h4>
                        <p>Earn nationally recognized certifications that boost your resume, Diploma Accompanying Certificate (SKPI), and career prospects.</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h4 style="color: var(--primary-color); margin-bottom: 10px;">
                            <i class="fas fa-leaf"></i> Environmental Impact (MALAS)
                        </h4>
                        <p>Participate in conservation programs and make a real difference in protecting our natural heritage.(TAUAHH PENGEN BELI TRUK)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>