<?php
require_once '../config/database.php';
$page_title = 'Pesan Kontak';
include '../partials/admin-header.php';

$db = new Database();

// Mark as read
if (isset($_GET['mark_read'])) {
    $id = $_GET['mark_read'];

    $db->update('contact_messages', [
        'status' => 'read'
    ], ['id' => $id]);

    header('Location: messages.php');
    exit;
}

// Delete message
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $db->delete('contact_messages', 'id', $id);

    header('Location: messages.php?msg=deleted');
    exit;
}

$messages = $db->select('contact_messages'); // Langsung dapat array

$success_msg = '';
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $success_msg = 'Pesan berhasil dihapus!';
}
?>

<div class="admin-header">
    <h1>Pesan Kontak</h1>
</div>

<?php if ($success_msg): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Pesan</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($messages && is_array($messages) && !empty($messages)): ?>
                <?php foreach($messages as $message): ?>
                <tr class="<?php echo $message['status'] == 'unread' ? 'unread-row' : ''; ?>">
                    <td><?php echo $message['id']; ?></td>
                    <td><?php echo htmlspecialchars($message['name']); ?></td>
                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                    <td><?php echo htmlspecialchars($message['phone'] ?? '-'); ?></td>
                    <td><?php echo substr(htmlspecialchars($message['message']), 0, 50) . '...'; ?></td>
                    <td>
                        <?php if ($message['status'] == 'unread'): ?>
                            <span class="badge badge-warning">Belum Dibaca</span>
                        <?php else: ?>
                            <span class="badge badge-success">Sudah Dibaca</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($message['created_at'])); ?></td>
                    <td class="action-buttons">
                        <a href="message-view.php?id=<?php echo $message['id']; ?>" class="btn-action btn-view">
                            <i class="fas fa-eye"></i>
                        </a>
                        <?php if ($message['status'] == 'unread'): ?>
                            <a href="?mark_read=<?php echo $message['id']; ?>" class="btn-action btn-check">
                                <i class="fas fa-check"></i>
                            </a>
                        <?php endif; ?>
                        <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $message['id']; ?>)" class="btn-action btn-delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">Belum ada pesan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pesan ini?')) {
        window.location.href = 'messages.php?delete=' + id;
    }
}
</script>

<?php include '../partials/admin-footer.php'; ?>