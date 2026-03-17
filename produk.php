<?php
require_once 'config/database.php';

$db = new Database();
$products = $db->select('products');
?>

<?php include 'partials/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Produk Kami</h1>
        <p>Berbagai pilihan kue kering berkualitas untuk Anda</p>
    </div>
</section>

<!-- Products Section -->
<section class="products-page">
    <div class="container">
        <!-- Category Filter -->
        <div class="category-filter">
            <button class="filter-btn active" data-category="all">Semua</button>
            <button class="filter-btn" data-category="Classic">Classic</button>
            <button class="filter-btn" data-category="Chocolate">Chocolate</button>
            <button class="filter-btn" data-category="Special">Special</button>
            <button class="filter-btn" data-category="Premium">Premium</button>
        </div>
        
        <!-- Products Grid -->
        <div class="products-grid" id="products-grid">
            <?php if ($products && isset($products)): ?>
                <?php foreach($products as $product): ?>
                <div class="product-card" data-category="<?php echo $product['category']; ?>">
                    <div class="product-image" onclick="openProductModal(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                        <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h3 onclick="openProductModal(<?php echo htmlspecialchars(json_encode($product)); ?>)"><?php echo $product['name']; ?></h3>
                        <p><?php echo substr($product['description'], 0, 100) . '...'; ?></p>
                        <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                        <a href="https://wa.me/6281253785873?text=Saya%20ingin%20memesan%20<?php echo urlencode($product['name']); ?>" class="btn-order" target="_blank">
                            <i class="fab fa-whatsapp"></i> Order Sekarang
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-products">Tidak ada produk tersedia.</p>
            <?php endif; ?>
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

<!-- Order CTA -->
<section class="order-cta">
    <div class="container">
        <h2>Siap Memesan?</h2>
        <p>Hubungi kami sekarang untuk melakukan pemesanan atau konsultasi produk</p>
        <a href="https://wa.me/6281234567890" class="btn btn-wa" target="_blank">
            <i class="fab fa-whatsapp"></i> Chat via WhatsApp
        </a>
    </div>
</section>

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

/* Product Modal Specific */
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

/* Make product card clickable */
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

/* Responsive */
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
    
    .modal-content {
        margin: 15px auto;
        padding: 15px;
    }
    
    .close-modal {
        top: 10px;
        right: 15px;
    }
}
</style>

<script>
// Product Modal Function
function openProductModal(product) {
    console.log('Opening modal for:', product); // Debugging
    
    // Set modal content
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
    const waLink = `https://wa.me/6281253785873?text=Saya%20ingin%20memesan%20${encodeURIComponent(product.name)}%20-%20${encodeURIComponent(product.description.substring(0, 100))}`;
    document.getElementById('modalWhatsAppLink').href = waLink;
    
    // Show modal
    document.getElementById('productModal').style.display = 'block';
    
    // Prevent body scrolling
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

// Product filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            button.classList.add('active');
            
            // Get category
            const category = button.getAttribute('data-category');
            
            // Filter products
            productCards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'partials/footer.php'; ?>