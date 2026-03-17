<?php
require_once '../config/database.php';
$page_title = 'Manajemen Produk';
include '../partials/admin-header.php';

$db = new Database();
$products = $db->select('products', [], 'id.asc');

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Note: Supabase PHP client might have different delete syntax
    // Adjust based on your actual implementation
    $result = $db->delete('products', 'id', $id);    

    if ($result) {
        header('Location: products.php?msg=deleted');
        exit;
    }
}

$success_msg = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') {
        $success_msg = 'Produk berhasil ditambahkan!';
    } elseif ($_GET['msg'] == 'updated') {
        $success_msg = 'Produk berhasil diperbarui!';
    } elseif ($_GET['msg'] == 'deleted') {
        $success_msg = 'Produk berhasil dihapus!';
    }
}
?>

<div class="admin-header">
    <h1>Manajemen Produk</h1>
    <a href="products-add.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Produk Baru
    </a>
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
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Unggulan</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products && isset($products) && !empty($products)): ?>
                <?php $no = 1; // variabel counter ?>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?php echo $no++; ?></td> <!-- pakai counter -->
                    <td>
                        <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="table-image">
                    </td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo $product['category']; ?></td>
                    <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if ($product['is_featured']): ?>
                            <span class="badge badge-success">Ya</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Tidak</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></td>
                    <td class="action-buttons">
                        <a href="products-edit.php?id=<?php echo $product['id']; ?>" class="btn-action btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $product['id']; ?>, this)" class="btn-action btn-delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">Belum ada produk</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
        window.location.href = 'products.php?delete=' + id;
    }
}
</script>

<?php include '../partials/admin-footer.php'; ?>