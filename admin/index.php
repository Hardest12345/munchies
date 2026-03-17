<?php
require_once '../config/database.php';
$page_title = 'Dashboard';
include '../partials/admin-header.php';

$db = new Database();

// Get statistics
$products = $db->select('products');
$total_products = $products && isset($products->data) ? count($products->data) : 0;

$messages = $db->select('contact_messages');
$total_messages = $messages && isset($messages->data) ? count($messages->data) : 0;

$unread_messages = $db->select('contact_messages', ['status' => 'unread']);
$total_unread = $unread_messages && isset($unread_messages->data) ? count($unread_messages->data) : 0;

// Get recent messages
$recent_messages = $db->select('contact_messages');
if ($recent_messages && isset($recent_messages->data)) {
    $recent_messages = array_slice($recent_messages->data, 0, 5);
} else {
    $recent_messages = [];
}
?>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-details">
            <h3>Total Produk</h3>
            <p class="stat-number"><?php echo $total_products; ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-details">
            <h3>Total Pesan</h3>
            <p class="stat-number"><?php echo $total_messages; ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        <div class="stat-details">
            <h3>Pesan Belum Dibaca</h3>
            <p class="stat-number"><?php echo $total_unread; ?></p>
        </div>
    </div>
</div>

<div class="dashboard-sections">
    <!-- Recent Messages -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2>Pesan Terbaru</h2>
            <a href="messages.php" class="btn-view-all">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent_messages)): ?>
                        <?php foreach($recent_messages as $message): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($message->name); ?></td>
                            <td><?php echo htmlspecialchars($message->email); ?></td>
                            <td><?php echo substr(htmlspecialchars($message->message), 0, 50) . '...'; ?></td>
                            <td>
                                <?php if ($message->status == 'unread'): ?>
                                    <span class="badge badge-warning">Belum Dibaca</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Sudah Dibaca</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($message->created_at)); ?></td>
                            <td>
                                <a href="message-view.php?id=<?php echo $message->id; ?>" class="btn-action btn-view">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pesan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="dashboard-section">
        <div class="section-header">
            <h2>Aksi Cepat</h2>
        </div>
        
        <div class="quick-actions">
            <a href="products-add.php" class="quick-action-card">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Produk</span>
            </a>
            <a href="products.php" class="quick-action-card">
                <i class="fas fa-edit"></i>
                <span>Kelola Produk</span>
            </a>
            <a href="messages.php" class="quick-action-card">
                <i class="fas fa-envelope"></i>
                <span>Lihat Pesan</span>
            </a>
            <a href="../index.php" target="_blank" class="quick-action-card">
                <i class="fas fa-globe"></i>
                <span>Lihat Website</span>
            </a>
        </div>
    </div>
</div>

<?php include '../partials/admin-footer.php'; ?>