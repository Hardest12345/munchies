<?php
require_once '../config/database.php';
$page_title = 'Tambah Produk';
include '../partials/admin-header.php';

$db = new Database();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category = $_POST['category'] ?? '';
    $image_url = $_POST['image_url'] ?? ''; // Hidden input
    $is_featured = isset($_POST['is_featured']) ? true : false;
    
    // Validasi
    if (empty($name) || empty($description) || empty($price) || empty($category) || empty($image_url)) {
        $error = 'Semua field harus diisi! Pastikan Anda sudah mengupload gambar.';
    } else {
        $data = [
            'name' => $name,
            'description' => $description,
            'price' => (float)$price,
            'category' => $category,
            'image_url' => $image_url,
            'is_featured' => $is_featured,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $result = $db->insert('products', $data);
        
        if ($result) {
            header('Location: products.php?msg=added');
            exit;
        } else {
            $error = 'Gagal menambahkan produk. Silakan coba lagi.';
        }
    }
}
?>

<div class="admin-header">
    <h1>Tambah Produk Baru</h1>
    <a href="products.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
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
        <input type="hidden" id="image_url" name="image_url" required>
        
        <!-- Bagian Upload Gambar (Sekarang jadi bagian utama) -->
        <div class="upload-section" style="margin-bottom: 30px; padding: 25px; background: linear-gradient(135deg, #f9f9f9, #f0f0f0); border-radius: 10px; border: 1px solid #e0e0e0;">
            <h3 style="margin-bottom: 15px; color: var(--dark);">
                <i class="fas fa-image" style="color: var(--primary); margin-right: 10px;"></i>
                Upload Gambar Produk
            </h3>
            <p style="color: #666; margin-bottom: 20px; font-size: 14px;">Upload gambar produk dari komputer Anda. Gambar akan otomatis tersimpan di server.</p>
            
            <!-- Upload Area -->
            <div class="upload-area" id="uploadArea" style="border: 3px dashed var(--primary); padding: 50px 20px; text-align: center; border-radius: 10px; cursor: pointer; background: white; transition: all 0.3s; margin-bottom: 20px;">
                <i class="fas fa-cloud-upload-alt" style="font-size: 64px; color: var(--primary); margin-bottom: 15px;"></i>
                <p style="font-size: 18px; font-weight: 500; margin-bottom: 10px; color: var(--dark);">Drag & drop gambar di sini</p>
                <p style="margin-bottom: 15px; color: #666;">atau</p>
                <button type="button" class="btn btn-primary" style="padding: 12px 30px;">
                    <i class="fas fa-folder-open"></i> Pilih File
                </button>
                <p style="font-size: 12px; color: #999; margin-top: 15px;">Format: JPG, JPEG, PNG, GIF, WEBP (Maks. 5MB)</p>
                <input type="file" id="fileInput" accept="image/*" style="display: none;">
            </div>
            
            <!-- Progress Bar -->
            <div id="uploadProgress" style="display: none; margin-bottom: 20px;">
                <div style="background: #f0f0f0; border-radius: 10px; height: 30px; overflow: hidden;">
                    <div id="progressBar" style="width: 0%; height: 100%; background: linear-gradient(90deg, var(--primary), var(--secondary)); border-radius: 10px; transition: width 0.3s; display: flex; align-items: center; justify-content: center; color: white; font-weight: 500;"></div>
                </div>
                <p id="progressText" style="text-align: center; margin-top: 10px; font-size: 14px; color: var(--dark);">0%</p>
            </div>
            
            <!-- Hasil Upload -->
            <div id="uploadResult" style="display: none; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 20px; padding: 20px; background: #e8f5e9; border-radius: 10px; border: 1px solid #a5d6a7;">
                    <div style="width: 80px; height: 80px; border-radius: 5px; overflow: hidden; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <img id="previewImage" src="" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1;">
                        <p style="color: #2e7d32; font-weight: 600; margin-bottom: 5px;">
                            <i class="fas fa-check-circle"></i> Upload Berhasil!
                        </p>
                        <p id="uploadFilename" style="font-size: 13px; color: #1b5e20; word-break: break-all;"></p>
                    </div>
                    <button type="button" id="resetUpload" class="btn btn-secondary btn-sm">
                        <i class="fas fa-redo"></i> Upload Ulang
                    </button>
                </div>
            </div>
            
            <!-- Preview Gambar (tambahan) -->
            <div id="imagePreview" style="display: none; margin-top: 20px; padding: 15px; background: white; border-radius: 5px; border: 1px solid #ddd;">
                <p style="font-weight: 500; margin-bottom: 10px; color: var(--dark);">Preview:</p>
                <img src="" alt="Preview" style="max-width: 300px; max-height: 200px; border-radius: 5px; border: 1px solid #ddd;">
            </div>
        </div>

        <!-- Form Data Produk -->
        <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 20px; color: var(--dark);">
                <i class="fas fa-info-circle" style="color: var(--primary); margin-right: 10px;"></i>
                Informasi Produk
            </h3>
            
            <div class="form-group">
                <label for="name">Nama Produk *</label>
                <input type="text" id="name" name="name" required placeholder="Contoh: Classic Chocolate Chip">
            </div>
            
            <div class="form-group">
                <label for="description">Deskripsi *</label>
                <textarea id="description" name="description" rows="5" required placeholder="Deskripsikan produk Anda..."></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" id="price" name="price" min="0" required placeholder="100000">
                </div>
                
                <div class="form-group">
                    <label for="category">Kategori *</label>
                    <select id="category" name="category" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Classic">Classic</option>
                        <option value="Chocolate">Chocolate</option>
                        <option value="Special">Special</option>
                        <option value="Premium">Premium</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group checkbox-group">
                <label style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="is_featured" value="1">
                    <span>Jadikan Produk Unggulan (akan tampil di halaman utama)</span>
                </label>
            </div>
            
            <div class="form-actions" style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                    <i class="fas fa-save"></i> Simpan Produk
                </button>
                <a href="products.php" class="btn btn-secondary">Batal</a>
            </div>
            
            <p style="font-size: 12px; color: #999; margin-top: 15px; text-align: center;">
                <i class="fas fa-info-circle"></i> Tombol simpan akan aktif setelah Anda mengupload gambar
            </p>
        </div>
    </form>
</div>

<style>
.upload-area:hover {
    border-color: var(--secondary) !important;
    background: #fafafa !important;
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

.checkbox-group {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 5px;
    border: 1px solid #eee;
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
const imagePreview = document.getElementById('imagePreview');
const submitBtn = document.getElementById('submitBtn');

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
                    
                    // Set image URL to hidden input
                    imageUrlInput.value = response.url;
                    
                    // Show preview
                    imagePreview.style.display = 'block';
                    imagePreview.querySelector('img').src = response.url;
                    
                    // Enable submit button
                    submitBtn.disabled = false;
                    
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
    imagePreview.style.display = 'none';
    fileInput.value = '';
    imageUrlInput.value = '';
    submitBtn.disabled = true;
}

// Reset upload button
resetUpload.addEventListener('click', resetUploadState);

// Form validation before submit
document.getElementById('productForm').addEventListener('submit', (e) => {
    if (!imageUrlInput.value) {
        e.preventDefault();
        alert('Anda harus mengupload gambar terlebih dahulu!');
    }
});

// Preview image when URL changes (for hidden input monitoring)
let lastImageUrl = '';
setInterval(() => {
    if (imageUrlInput.value && imageUrlInput.value !== lastImageUrl) {
        lastImageUrl = imageUrlInput.value;
        imagePreview.style.display = 'block';
        imagePreview.querySelector('img').src = imageUrlInput.value;
        submitBtn.disabled = false;
    }
}, 500);
</script>

<?php include '../partials/admin-footer.php'; ?>