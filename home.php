<?php
require_once 'config/database.php';

$db = new Database();

// Ambil produk unggulan dengan filter is_featured = true
// Note: Di Supabase, boolean true ditulis sebagai 'true' (string)
$featuredProducts = $db->select('products', ['is_featured' => 'true'], 'created_at.desc', 3);

// Jika tidak ada produk unggulan, ambil produk terbaru sebagai fallback
if (empty($featuredProducts)) {
    $featuredProducts = $db->select('products', [], 'created_at.desc', 3);
}
?>
<?php include 'partials/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Selamat Datang di <span class="highlight">WSMunchies</span></h1>
            <p>Nikmati kelezatan kue kering berkualitas untuk momen spesial Anda</p>
            <a href="/produk" class="btn btn-primary">Lihat Produk</a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products">
    <div class="container">
        <h2 class="section-title">Produk Unggulan Kami</h2>
        
        <div class="products-wrapper">
            <!-- Look Cookies - Kiri Bawah -->
            <div class="decor-left">
                <img src="assets/images/look_cookies.png" alt="Look Cookies" class="decor-image">
            </div>
            
            <!-- Products Grid -->
            <div class="products-grid">
                <?php if (!empty($featuredProducts)): ?>
                    <?php foreach($featuredProducts as $product): ?>
                    <div class="product-card">
                        <div class="product-image" onclick="openProductModal(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                            <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                        </div>
                        <div class="product-info">
                            <h3 onclick="openProductModal(<?php echo htmlspecialchars(json_encode($product)); ?>)"><?php echo $product['name']; ?></h3>
                            <p><?php echo substr($product['description'], 0, 50) . '...'; ?></p>
                            <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                            <a href="https://wa.me/6281234567890?text=Saya%20tertarik%20dengan%20<?php echo urlencode($product['name']); ?>" class="btn-order" target="_blank">Order Sekarang</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-products">Tidak ada produk tersedia.</p>
                <?php endif; ?>
            </div>
            
            <!-- Eat Cookies - Kanan Bawah -->
            <div class="decor-right">
                <img src="assets/images/eat_cookies.png" alt="Eat Cookies" class="decor-image">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>Tentang WSMunchies</h2>
                <p>WSMunchies adalah rumah bagi para pecinta kue kering yang mengutamakan kualitas dan cita rasa. Berdiri sejak 2020, kami berkomitmen untuk menghadirkan kue kering terbaik dengan bahan-bahan pilihan dan proses pembuatan yang higienis.</p>
                <p>Setiap kue yang kami buat selalu menggunakan resep rahasia keluarga yang telah diwariskan turun-temurun, dipadukan dengan inovasi modern untuk menciptakan cita rasa yang istimewa.</p>
                <a href="/profil" class="btn btn-secondary">Selengkapnya</a>
            </div>
            <div class="about-image">
                <img src="assets/images/img5.jpeg" alt="Tentang WSMunchies">
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-us">
    <div class="container">
        <h2 class="section-title">Alasan Memilih WSMunchies</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-leaf"></i>
                <h3>Bahan Berkualitas</h3>
                <p>Kami hanya menggunakan bahan-bahan premium dan segar untuk setiap produk kami.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-certificate"></i>
                <h3>Halal & Higienis</h3>
                <p>Semua produk kami bersertifikat halal dan diproses dengan standar kebersihan tinggi.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-truck"></i>
                <h3>Pengiriman Cepat</h3>
                <p>Kami bekerja sama dengan jasa pengiriman terpercaya untuk memastikan produk sampai tepat waktu.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-gift"></i>
                <h3>Kemasan Eksklusif</h3>
                <p>Kemasan cantik dan aman, cocok untuk hadiah atau hantaran.</p>
            </div>
        </div>
    </div>
</section>

<!-- Product Modal -->
<div id="productModal" class="modal">
    <div class="modal-content product-modal-content">
        <span class="close-modal" onclick="closeProductModal()">&times;</span>
        
        <div class="modal-product-detail">
            <div class="modal-product-image">
                <img id="modalImage" src="" alt="Product Image">
            </div>
            
            <div class="modal-product-info">
                <h2 id="modalTitle"></h2>
                
                <div class="modal-product-category">
                    <span class="category-badge" id="modalCategory"></span>
                </div>
                
                <div class="modal-product-price">
                    <span class="price-label">Harga:</span>
                    <span class="price-value" id="modalPrice"></span>
                </div>
                
                <div class="modal-product-description">
                    <h3>Deskripsi Produk</h3>
                    <p id="modalDescription"></p>
                </div>
                
                <div class="modal-product-actions">
                    <a href="https://wa.me/6281234567890" id="modalWhatsAppLink" class="btn-order btn-large" target="_blank">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                    
                    <button onclick="closeProductModal()" class="btn-secondary">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
