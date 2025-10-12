<?php
require_once 'includes/config.php';

$page_title = 'Kontak';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = cleanInput($_POST['nama']);
    $email = cleanInput($_POST['email']);
    $subjek = cleanInput($_POST['subjek']);
    $pesan = cleanInput($_POST['pesan']);
    
    // Validation
    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $query = "INSERT INTO kontak (nama, email, subjek, pesan) VALUES ('$nama', '$email', '$subjek', '$pesan')";
        
        if ($conn->query($query)) {
            $success = 'Thank you for your message! We will get back to you soon.';
            $_POST = array(); // Clear form
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<style>
.contact-info-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: var(--shadow);
    text-align: center;
}

.contact-info-box i {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.contact-info-box h3 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

.map-container {
    width: 100%;
    height: 400px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow);
}
</style>

<!-- Page Header -->
<section class="hero" style="min-height: 300px; padding: 80px 20px;">
    <div class="hero-content">
        <h1>Contact Us</h1>
        <p>Get in touch with us for any questions or inquiries</p>
    </div>
</section>

<!-- Contact Info Section -->
<section class="section bg-light">
    <div class="container">
        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <div class="contact-info-box">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Address</h3>
                <p><?php echo htmlspecialchars(getPengaturan('alamat')); ?></p>
            </div>
            
            <div class="contact-info-box">
                <i class="fas fa-envelope"></i>
                <h3>Email</h3>
                <p><a href="mailto:<?php echo getPengaturan('email'); ?>"><?php echo htmlspecialchars(getPengaturan('email')); ?></a></p>
            </div>
            
            <div class="contact-info-box">
                <i class="fas fa-phone"></i>
                <h3>Phone</h3>
                <p><?php echo htmlspecialchars(getPengaturan('telepon')); ?></p>
            </div>
            
            <div class="contact-info-box">
                <i class="fab fa-instagram"></i>
                <h3>Instagram</h3>
                <p><a href="https://instagram.com/<?php echo str_replace('@', '', getPengaturan('instagram')); ?>" target="_blank"><?php echo htmlspecialchars(getPengaturan('instagram')); ?></a></p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="section">
    <div class="container">
        <div class="grid grid-2">
            <!-- Form -->
            <div>
                <div class="section-header" style="text-align: left; margin-bottom: 30px;">
                    <h2>Send Us Feedback</h2>
                    <p>Fill out the form below and we'll respond as soon as possible</p>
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
                        <label for="nama">Full Name *</label>
                        <input type="text" id="nama" name="nama" class="form-control" 
                               value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subjek">Subject *</label>
                        <input type="text" id="subjek" name="subjek" class="form-control" 
                               value="<?php echo isset($_POST['subjek']) ? htmlspecialchars($_POST['subjek']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="pesan">Message *</label>
                        <textarea id="pesan" name="pesan" class="form-control" rows="6" required><?php echo isset($_POST['pesan']) ? htmlspecialchars($_POST['pesan']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
            
            <!-- Map -->
            <div>
                <div class="section-header" style="text-align: left; margin-bottom: 30px;">
                    <h2>Find Us On</h2>
                    <p>Visit our Secretariat or contact us via social media below</p>
                </div>
                
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6662716719204!2d106.7772787!3d-6.1857364!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f6fa7ad2e539%3A0xf4631ccaa3f56416!2sUniversitas%20Esa%20Unggul%20Kampus%20Jakarta!5e0!3m2!1sen!2sid!4v1234567890123"
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <div style="margin-top: 30px;">
                    <h3 style="color: var(--primary-color); margin-bottom: 15px;">Follow Us</h3>
                    <div class="social-links" style="justify-content: flex-start;">
                        <a href="https://instagram.com/<?php echo str_replace('@', '', getPengaturan('instagram')); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="mailto:<?php echo getPengaturan('email'); ?>"><i class="fas fa-envelope"></i></a>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', getPengaturan('telepon')); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>