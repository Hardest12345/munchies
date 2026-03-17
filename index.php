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
            <a href="produk.php" class="btn btn-primary">Lihat Produk</a>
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
                <a href="profil.php" class="btn btn-secondary">Selengkapnya</a>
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

<style>
/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    overflow-y: auto;
}

.modal-content {
    background-color: #fff;
    margin: 30px auto;
    padding: 20px;
    border-radius: 15px;
    width: 90%;
    max-width: 900px;
    position: relative;
    animation: modalFadeIn 0.3s;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.close-modal {
    position: absolute;
    right: 20px;
    top: 15px;
    font-size: 35px;
    font-weight: bold;
    color: #999;
    cursor: pointer;
    transition: color 0.3s;
    z-index: 1;
}

.close-modal:hover {
    color: var(--primary);
}

.product-modal-content {
    padding: 30px;
}

.modal-product-detail {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-top: 20px;
}

.modal-product-image {
    background: #f9f9f9;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #eee;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.modal-product-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    display: block;
    transition: transform 0.3s;
}

.modal-product-image:hover img {
    transform: scale(1.05);
}

.modal-product-info {
    padding: 10px;
}

.modal-product-info h2 {
    color: var(--dark);
    font-size: 28px;
    margin-bottom: 15px;
    border-bottom: 2px solid var(--primary);
    padding-bottom: 10px;
}

.modal-product-category {
    margin-bottom: 15px;
}

.category-badge {
    display: inline-block;
    padding: 5px 15px;
    background: var(--primary);
    color: white;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
}

.modal-product-price {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid var(--primary);
}

.price-label {
    font-size: 16px;
    color: #666;
    margin-right: 10px;
}

.price-value {
    font-size: 28px;
    font-weight: 700;
    color: var(--primary);
}

.modal-product-description {
    margin-bottom: 25px;
}

.modal-product-description h3 {
    color: var(--dark);
    font-size: 18px;
    margin-bottom: 10px;
}

.modal-product-description p {
    color: #666;
    line-height: 1.8;
    font-size: 15px;
}

.modal-product-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 25px;
}

.btn-large {
    padding: 15px 30px;
    font-size: 16px;
    text-align: center;
    flex: 1;
    min-width: 200px;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background 0.3s;
    flex: 1;
    min-width: 200px;
}

.btn-secondary:hover {
    background: #5a6268;
}

.product-image {
    cursor: pointer;
    transition: opacity 0.3s;
}

.product-image:hover {
    opacity: 0.9;
}

.product-info h3 {
    cursor: pointer;
    transition: color 0.3s;
}

.product-info h3:hover {
    color: var(--primary);
}

@media (max-width: 768px) {
    .modal-product-detail {
        grid-template-columns: 1fr;
    }
    
    .modal-product-image img {
        height: 300px;
    }
    
    .modal-product-actions {
        flex-direction: column;
    }
    
    .btn-large, .btn-secondary {
        width: 100%;
    }
}
</style>

<script>
// Product Modal Functions
function openProductModal(product) {
    console.log('Opening modal for:', product);
    
    document.getElementById('modalImage').src = product.image_url;
    document.getElementById('modalTitle').textContent = product.name;
    document.getElementById('modalCategory').textContent = product.category;
    
    // Format price
    const price = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(product.price);
    document.getElementById('modalPrice').textContent = price;
    
    document.getElementById('modalDescription').textContent = product.description;
    
    // Set WhatsApp link
    const waLink = `https://wa.me/6281234567890?text=Saya%20ingin%20memesan%20${encodeURIComponent(product.name)}%20-%20${encodeURIComponent(product.description.substring(0, 100))}`;
    document.getElementById('modalWhatsAppLink').href = waLink;
    
    // Show modal
    document.getElementById('productModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    document.getElementById('productModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target == modal) {
        closeProductModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeProductModal();
    }
});
</script>

<?php include 'partials/footer.php'; ?>