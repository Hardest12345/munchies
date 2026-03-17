// Sidebar Toggle
const sidebarToggle = document.querySelector('.sidebar-toggle');
const sidebar = document.querySelector('.admin-sidebar');

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', (e) => {
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    }
});

// Form validation
const adminForms = document.querySelectorAll('.admin-form');
adminForms.forEach(form => {
    form.addEventListener('submit', (e) => {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = '#dc3545';
                isValid = false;
                
                // Add error message
                let errorMsg = field.parentElement.querySelector('.error-message');
                if (!errorMsg) {
                    errorMsg = document.createElement('small');
                    errorMsg.className = 'error-message';
                    errorMsg.style.color = '#dc3545';
                    errorMsg.textContent = 'Field ini harus diisi';
                    field.parentElement.appendChild(errorMsg);
                }
            } else {
                field.style.borderColor = '#ddd';
                const errorMsg = field.parentElement.querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    });
});

// Preview image URL
const imageUrlInput = document.getElementById('image_url');
if (imageUrlInput) {
    imageUrlInput.addEventListener('change', function() {
        // You could add image preview functionality here
        console.log('Image URL changed:', this.value);
    });
}

// Confirm actions
function confirmAction(message, url) {
    if (confirm(message)) {
        window.location.href = url;
    }
}

// Auto-hide alerts after 5 seconds
const alerts = document.querySelectorAll('.alert');
alerts.forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => {
            alert.remove();
        }, 500);
    }, 5000);
});

function confirmDelete(id, el) {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
        fetch('products-delete.php?id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hapus row dari tabel
                    const row = el.closest('tr');
                    row.remove();
                } else {
                    alert('Gagal menghapus produk: ' + data.message);
                }
            })
            .catch(err => {
                alert('Terjadi kesalahan: ' + err);
            });
    }
}