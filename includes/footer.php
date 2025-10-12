<!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <div class="footer-logo">
                        <img src="<?php echo SITE_URL; ?>/assets/img/Logo.png" alt="HIMPALA">
                        <h3>HIMPALA</h3>
                    </div>
                    <p><?php echo getPengaturan('site_tagline'); ?></p>
                    <div class="social-links">
                        <a href="https://instagram.com/<?php echo str_replace('@', '', getPengaturan('instagram')); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="mailto:<?php echo getPengaturan('email'); ?>"><i class="fas fa-envelope"></i></a>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', getPengaturan('telepon')); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/profil.php">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/divisi.php">Divisions</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/prestasi.php">Achievements</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/berita.php">News</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/galeri.php">Gallery</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pendaftaran.php">Join Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/kontak.php">Contact</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/admin/login.php">Admin Login</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Contact Info</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo getPengaturan('alamat'); ?></li>
                        <li><i class="fas fa-envelope"></i> <?php echo getPengaturan('email'); ?></li>
                        <li><i class="fas fa-phone"></i> <?php echo getPengaturan('telepon'); ?></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> HIMAPALA. All rights reserved. | Created By YooowwMann</p>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
    
    <?php if (isset($extra_js)): ?>
        <?php echo $extra_js; ?>
    <?php endif; ?>
</body>
</html>