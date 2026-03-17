<?php
require_once '../config/database.php';
$page_title = 'Detail Pesan';
include '../partials/admin-header.php';

$db = new Database();
$id = $_GET['id'] ?? 0;

// Get message details
$result = $db->select('contact_messages', ['id' => $id]);
$message = null;

// Debug - lihat struktur data
// echo '<pre>'; print_r($result); echo '</pre>';

if (!empty($result) && is_array($result) && count($result) > 0) {
    // Ambil pesan pertama (karena select dengan where mengembalikan array)
    $message = $result[0];

    // Mark as read if unread
    if ($message['status'] == 'unread') {
        $db->update(
            'contact_messages',
            ['status' => 'read'],
            ['id' => $id]
        );
        $message['status'] = 'read'; // Update status di array
    }
} else {
    // Jika tidak ditemukan, redirect
    header('Location: messages.php');
    exit;
}
?>

<div class="admin-header">
    <h1>Detail Pesan</h1>
    <a href="messages.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="message-detail">
    <div class="message-header">
        <div class="message-status">
            Status: 
            <?php if ($message['status'] == 'read'): ?>
                <span class="badge badge-success">Sudah Dibaca</span>
            <?php else: ?>
                <span class="badge badge-warning">Belum Dibaca</span>
            <?php endif; ?>
        </div>
        <div class="message-date">
            Dikirim: <?php echo date('d F Y H:i', strtotime($message['created_at'])); ?>
        </div>
    </div>
    
    <div class="message-content">
        <div class="message-info">
            <div class="info-group">
                <label>Nama:</label>
                <p><?php echo htmlspecialchars($message['name']); ?></p>
            </div>
            
            <div class="info-group">
                <label>Email:</label>
                <p><a href="mailto:<?php echo $message['email']; ?>"><?php echo $message['email']; ?></a></p>
            </div>
            
            <?php if (!empty($message['phone'])): ?>
            <div class="info-group">
                <label>Telepon/WhatsApp:</label>
                <p>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $message['phone']); ?>" target="_blank">
                        <?php echo htmlspecialchars($message['phone']); ?>
                    </a>
                </p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="message-body">
            <h3>Isi Pesan:</h3>
            <div class="message-text">
                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
            </div>
        </div>
    </div>
    
    <div class="message-actions">
        <a href="mailto:<?php echo $message['email']; ?>" class="btn btn-primary">
            <i class="fas fa-reply"></i> Balas Email
        </a>
        
        <?php if (!empty($message['phone'])): ?>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $message['phone']); ?>?text=Halo%20<?php echo urlencode($message['name']); ?>,%20saya%20dari%20WSCookies%20membalas%20pesan%20Anda:" class="btn btn-wa" target="_blank">
            <i class="fab fa-whatsapp"></i> Balas WhatsApp
        </a>
        <?php endif; ?>
        
        <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $message['id']; ?>)" class="btn btn-danger">
            <i class="fas fa-trash"></i> Hapus Pesan
        </a>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pesan ini?')) {
        window.location.href = 'messages.php?delete=' + id;
    }
}
</script>

<?php include '../partials/admin-footer.php'; ?>