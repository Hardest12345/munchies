<?php
require_once '../config/database.php';
$page_title = 'Edit Produk';
include '../partials/admin-header.php';

$db = new Database();
$error = '';
$success = '';

// Get product ID from URL
$id = $_GET['id'] ?? 0;

// Fetch product data
$result = $db->select('products', ['id' => $id]);
$product = null;

if ($result && isset($result) && !empty($result)) {
    $product = $result[0];
} else {
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $image_url = $_POST['image_url'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? true : false;
    
    // Validasi
    if (empty($name) || empty($description) || empty($price) || empty($category) || empty($image_url)) {
        $error = 'Semua field harus diisi! Pastikan gambar sudah terupload.';
    } else {
        $data = [
            'name' => $name,
            'description' => $description,
            'price' => (float)$price,
            'category' => $category,
            'image_url' => $image_url,
            'is_featured' => $is_featured
        ];
        
        // Update product
        $result = $db->update('products', $data, ['id' => $id]);
        
        if ($result !== false) {
            header('Location: products.php?msg=updated');
            exit;
        } else {
            $error = 'Gagal memperbarui produk. Silakan coba lagi.';
        }
    }
}
?>

<div class="admin-header">
    <h1>Edit Produk: <?php echo htmlspecialchars($product['name']); ?></h1>
    <a href="products.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="" class="admin-form" id="productForm" enctype="multipart/form-data">
        <!-- Hidden input untuk image_url -->
        <input type="hidden" id="image_url" name="image_url" value="<?php echo htmlspecialchars($product['image_url']); ?>" required>
        
        <!-- Bagian Upload/Ganti Gambar -->
        <div class="upload-section" style="margin-bottom: 30px; padding: 25px; background: linear-gradient(135deg, #f9f9f9, #f0f0f0); border-radius: 10px; border: 1px solid #e0e0e0;">
            <h3 style="margin-bottom: 15px; color: var(--dark);">
                <i class="fas fa-image" style="color: var(--primary); margin-right: 10px;"></i>
                Gambar Produk
            </h3>
            
            <!-- Gambar Saat Ini -->
            <div style="margin-bottom: 25px; padding: 15px; background: white; border-radius: 8px; border: 1px solid #e0e0e0;">
                <p style="font-weight: 600; margin-bottom: 10px; color: var(--dark);">
                    <i class="fas fa-eye"></i> Gambar Saat Ini:
                </p>
                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Current" style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 3px solid var(--primary); box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <div>
                        <p style="color: #666; margin-bottom: 5px;">URL gambar saat ini:</p>
                        <code style="background: #f0f0f0; padding: 8px; border-radius: 4px; display: inline-block; max-width: 300px; word-break: break-all;"><?php echo htmlspecialchars($product['image_url']); ?></code>
                    </div>
                </div>
            </div>
            
            <p style="color: #666; margin-bottom: 20px; font-size: 14px;">
                <i class="fas fa-info-circle"></i> Upload gambar baru jika ingin mengganti gambar produk. Biarkan kosong jika tidak ingin mengganti.
            </p>
            
            <!-- Upload Area untuk Gambar Baru -->
            <div class="upload-area" id="uploadArea" style="border: 3px dashed var(--primary); padding: 40px 20px; text-align: center; border-radius: 10px; cursor: pointer; background: white; transition: all 0.3s; margin-bottom: 20px;">
                <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: var(--primary); margin-bottom: 15px;"></i>
                <p style="font-size: 18px; font-weight: 500; margin-bottom: 10px; color: var(--dark);">Drag & drop gambar baru di sini</p>
                <p style="margin-bottom: 15px; color: #666;">atau</p>
                <button type="button" class="btn btn-primary" style="padding: 12px 30px;">
                    <i class="fas fa-folder-open"></i> Pilih File Baru
                </button>
                <p style="font-size: 12px; color: #999; margin-top: 15px;">Format: JPG, JPEG, PNG, GIF, WEBP (Maks. 5MB)</p>
                <input type="file" id="fileInput" accept="image/*" style="display: none;">
            </div>
            
            <!-- Progress Bar Upload -->
            <div id="uploadProgress" style="display: none; margin-bottom: 20px;">
                <div style="background: #f0f0f0; border-radius: 10px; height: 30px; overflow: hidden;">
                    <div id="progressBar" style="width: 0%; height: 100%; background: linear-gradient(90deg, var(--primary), var(--secondary)); border-radius: 10px; transition: width 0.3s; display: flex; align-items: center; justify-content: center; color: white; font-weight: 500;"></div>
                </div>
                <p id="progressText" style="text-align: center; margin-top: 10px; font-size: 14px; color: var(--dark);">0%</p>
            </div>
            
            <!-- Hasil Upload Gambar Baru -->
            <div id="uploadResult" style="display: none; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 20px; padding: 20px; background: #e8f5e9; border-radius: 10px; border: 1px solid #a5d6a7;">
                    <div style="width: 80px; height: 80px; border-radius: 5px; overflow: hidden; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <img id="previewImage" src="" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1;">
                        <p style="color: #2e7d32; font-weight: 600; margin-bottom: 5px;">
                            <i class="fas fa-check-circle"></i> Upload Gambar Baru Berhasil!
                        </p>
                        <p id="uploadFilename" style="font-size: 13px; color: #1b5e20; word-break: break-all;"></p>
                        <p style="font-size: 12px; color: #2e7d32; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Gambar produk akan diganti dengan yang baru
                        </p>
                    </div>
                    <button type="button" id="resetUpload" class="btn btn-secondary btn-sm">
                        <i class="fas fa-undo"></i> Batalkan
                    </button>
                </div>
            </div>
            
            <!-- Preview Gambar Baru -->
            <div id="newImagePreview" style="display: none; margin-top: 20px; padding: 15px; background: white; border-radius: 8px; border: 1px solid var(--primary);">
                <p style="font-weight: 600; margin-bottom: 10px; color: var(--dark);">
                    <i class="fas fa-image"></i> Preview Gambar Baru:
                </p>
                <img src="" alt="New Preview" style="max-width: 300px; max-height: 200px; border-radius: 5px; border: 2px solid var(--primary);">
            </div>
        </div>

        <!-- Form Data Produk -->
        <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 20px; color: var(--dark);">
                <i class="fas fa-edit" style="color: var(--primary); margin-right: 10px;"></i>
                Edit Informasi Produk
            </h3>
            
            <div class="form-group">
                <label for="name">Nama Produk *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required placeholder="Contoh: Classic Chocolate Chip">
            </div>
            
            <div class="form-group">
                <label for="description">Deskripsi *</label>
                <textarea id="description" name="description" rows="5" required placeholder="Deskripsikan produk Anda..."><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" id="price" name="price" min="0" value="<?php echo $product['price']; ?>" required placeholder="100000">
                </div>
                
                <div class="form-group">
                    <label for="category">Kategori *</label>
                    <select id="category" name="category" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Classic" <?php echo $product['category'] == 'Classic' ? 'selected' : ''; ?>>Classic</option>
                        <option value="Chocolate" <?php echo $product['category'] == 'Chocolate' ? 'selected' : ''; ?>>Chocolate</option>
                        <option value="Special" <?php echo $product['category'] == 'Special' ? 'selected' : ''; ?>>Special</option>
                        <option value="Premium" <?php echo $product['category'] == 'Premium' ? 'selected' : ''; ?>>Premium</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group checkbox-group" style="background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #eee;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?php echo $product['is_featured'] ? 'checked' : ''; ?>>
                    <span style="font-weight: 500;">Jadikan Produk Unggulan (akan tampil di halaman utama)</span>
                </label>
            </div>
            
            <div class="form-actions" style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="products.php" class="btn btn-secondary" style="padding: 12px 30px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
            
            <p style="font-size: 12px; color: #999; margin-top: 15px; text-align: center; border-top: 1px solid #eee; padding-top: 15px;">
                <i class="fas fa-info-circle"></i> Jika Anda mengupload gambar baru, gambar lama akan tetap tersimpan di server (tidak otomatis dihapus)
            </p>
        </div>
    </form>
</div>

<style>
.upload-area:hover {
    border-color: var(--secondary) !important;
    background: #fafafa !important;
    transform: scale(1.02);
}

.btn-sm {
    padding: 8px 15px;
    font-size: 13px;
}

.form-group label {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 8px;
    display: block;
}

.form-group input, 
.form-group select, 
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-family: inherit;
    transition: all 0.3s;
}

.form-group input:focus, 
.form-group select:focus, 
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(192, 133, 82, 0.1);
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

<script>
// Upload functionality
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('fileInput');
const uploadProgress = document.getElementById('uploadProgress');
const progressBar = document.getElementById('progressBar');
const progressText = document.getElementById('progressText');
const uploadResult = document.getElementById('uploadResult');
const previewImage = document.getElementById('previewImage');
const uploadFilename = document.getElementById('uploadFilename');
const resetUpload = document.getElementById('resetUpload');
const imageUrlInput = document.getElementById('image_url');
const newImagePreview = document.getElementById('newImagePreview');

// Store original image URL
const originalImageUrl = imageUrlInput.value;

// Click on upload area
uploadArea.addEventListener('click', (e) => {
    if (e.target.tagName !== 'BUTTON') {
        fileInput.click();
    }
});

// Click on the button inside upload area
uploadArea.querySelector('button').addEventListener('click', (e) => {
    e.stopPropagation();
    fileInput.click();
});

// Drag & drop
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#4B2E2B';
    uploadArea.style.backgroundColor = '#f0f0f0';
    uploadArea.style.transform = 'scale(1.02)';
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'var(--primary)';
    uploadArea.style.backgroundColor = 'white';
    uploadArea.style.transform = 'scale(1)';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'var(--primary)';
    uploadArea.style.backgroundColor = 'white';
    uploadArea.style.transform = 'scale(1)';
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        handleFileUpload(files[0]);
    }
});

// File input change
fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        handleFileUpload(e.target.files[0]);
    }
});

// Handle file upload
function handleFileUpload(file) {
    // Validate file type
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        alert('Tipe file tidak diizinkan. Gunakan JPG, JPEG, PNG, GIF, atau WEBP.');
        return;
    }
    
    // Validate file size (5MB)
    if (file.size > 5 * 1024 * 1024) {
        alert('File terlalu besar. Maksimal 5MB.');
        return;
    }
    
    // Show progress
    uploadArea.style.display = 'none';
    uploadProgress.style.display = 'block';
    uploadResult.style.display = 'none';
    
    // Create form data
    const formData = new FormData();
    formData.append('image', file);
    
    // Upload via AJAX
    const xhr = new XMLHttpRequest();
    
    xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) {
            const percent = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percent + '%';
            progressBar.textContent = percent + '%';
            progressText.textContent = 'Mengupload... ' + percent + '%';
        }
    });
    
    xhr.addEventListener('load', () => {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    // Show result
                    uploadProgress.style.display = 'none';
                    uploadResult.style.display = 'block';
                    
                    previewImage.src = response.url;
                    uploadFilename.textContent = file.name;
                    
                    // Update hidden input with new image URL
                    imageUrlInput.value = response.url;
                    
                    // Show preview of new image
                    newImagePreview.style.display = 'block';
                    newImagePreview.querySelector('img').src = response.url;
                    
                } else {
                    alert('Upload gagal: ' + response.message);
                    resetUploadState();
                }
            } catch (e) {
                alert('Error parsing response');
                resetUploadState();
            }
        } else {
            alert('Upload gagal dengan status: ' + xhr.status);
            resetUploadState();
        }
    });
    
    xhr.addEventListener('error', () => {
        alert('Network error');
        resetUploadState();
    });
    
    xhr.open('POST', 'upload.php', true);
    xhr.send(formData);
}

// Reset upload state
function resetUploadState() {
    uploadArea.style.display = 'block';
    uploadProgress.style.display = 'none';
    uploadResult.style.display = 'none';
    newImagePreview.style.display = 'none';
    fileInput.value = '';
    imageUrlInput.value = originalImageUrl;
}

// Reset upload button
resetUpload.addEventListener('click', resetUploadState);

// Form validation before submit
document.getElementById('productForm').addEventListener('submit', (e) => {
    if (!imageUrlInput.value) {
        e.preventDefault();
        alert('Gambar produk tidak boleh kosong!');
    }
});

// Confirm before leaving if there are unsaved changes
let formChanged = false;
const formInputs = document.querySelectorAll('#productForm input, #productForm textarea, #productForm select');
formInputs.forEach(input => {
    input.addEventListener('change', () => {
        formChanged = true;
    });
});

window.addEventListener('beforeunload', (e) => {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
    }
});
</script>

<?php include '../partials/admin-footer.php'; ?>