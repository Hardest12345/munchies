<?php
require_once 'config/database.php';

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = 'Nama, Email, dan Pesan harus diisi!';
    } else {
        $db = new Database();
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'status' => 'unread'
        ];
        
        $result = $db->insert('contact_messages', $data);
        
        if ($result) {
            $message_sent = true;
        } else {
            $error_message = 'Gagal mengirim pesan. Silakan coba lagi.';
        }
    }
}
?>

<?php include 'partials/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <p>Kami siap mendengar saran, kritik, dan pertanyaan Anda</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-page">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h2>Kirim Pesan</h2>
                
                <?php if ($message_sent): ?>
                    <div class="alert success">
                        <i class="fas fa-check-circle"></i>
                        Pesan Anda telah terkirim! Kami akan segera merespon.
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="contact-form">
                    <div class="form-group">
                        <label for="name">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Nomor Telepon/WhatsApp</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Pesan *</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div class="contact-info-wrapper">
                <h2>Informasi Kontak</h2>
                
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Alamat</h3>
                        <p>Jl. Contoh No. 123, Kel. Contoh, Kec. Contoh<br>Jakarta, Indonesia 12345</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <h3>Telepon</h3>
                        <p>+62 812-3456-7890</p>
                        <p>+62 812-3456-7891</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>info@wsmunchies.com</p>
                        <p>cs@wsmunchies.com</p>
                    </div>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Jam Operasional</h3>
                        <p>Senin - Jumat: 08.00 - 20.00</p>
                        <p>Sabtu: 09.00 - 18.00</p>
                        <p>Minggu & Hari Libur: Tutup</p>
                    </div>
                </div>
                
                <div class="social-media-section">
                    <h3>Media Sosial</h3>
                    <div class="social-media-grid">
                        <a href="#" class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-instagram"></i>
                            <span>Instagram</span>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                        <a href="#" class="social-icon">
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d106.64274186676679!3d-6.214271599999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta!5e0!3m2!1sen!2sid!4v1621234567890!5m2!1sen!2sid" 
        width="100%" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
    </iframe>
</section>

<?php include 'partials/footer.php'; ?>