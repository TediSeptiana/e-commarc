<?php
// admin/products.php
$pageTitle = 'Manajemen Produk';
$currentPage = 'products';
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/includes/header.php';

try {
    $stmt = $pdo->query("
        SELECT p.*, c.category_name, pi.image_url 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
        WHERE p.is_active = 1
        ORDER BY p.created_at DESC
    ");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert error'>Error: " . $e->getMessage() . "</div>";
    $products = [];
}
?>

<div class="data-card">
    <div class="card-header">
        <h3>Daftar Produk</h3>
        <a href="product_add.php" class="cta-btn" style="padding: 8px 16px; font-size: 0.85rem;">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada produk</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo $product['image_url'] ?: 'assets/img/placeholder.png'; ?>" 
                                     alt="<?php echo $product['product_name']; ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            </td>
                            <td>
                                <strong><?php echo $product['product_name']; ?></strong><br>
                                <small class="text-muted">SKU: <?php echo $product['sku']; ?></small>
                            </td>
                            <td><?php echo $product['category_name']; ?></td>
                            <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="<?php echo $product['stock_quantity'] < 10 ? 'text-danger' : ''; ?>">
                                    <?php echo $product['stock_quantity']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $product['is_active'] ? 'status-delivered' : 'status-cancelled'; ?>">
                                    <?php echo $product['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 10px;">
                                    <a href="product_edit.php?id=<?php echo $product['product_id']; ?>" class="text-info" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="javascript:void(0)" 
                                       onclick="showDeleteModal(<?php echo $product['product_id']; ?>, '<?php echo addslashes($product['product_name']); ?>')" 
                                       class="text-danger" title="Hapus"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="modal-title">Hapus Produk?</div>
        <div class="modal-desc">
            Apakah Anda yakin ingin menghapus produk <strong id="deleteProductName"></strong>? Tindakan ini tidak dapat dibatalkan.
        </div>
        <div class="modal-footer">
            <button class="modal-btn btn-cancel" onclick="hideDeleteModal()">Batal</button>
            <button class="modal-btn btn-delete" id="confirmDeleteBtn">Hapus Sekarang</button>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" class="toast-container"></div>

<script>
let currentDeleteId = null;
const modal = document.getElementById('deleteModal');
const productNameEl = document.getElementById('deleteProductName');
const confirmBtn = document.getElementById('confirmDeleteBtn');

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle');
    
    toast.innerHTML = `
        <i class="fas ${icon} toast-icon"></i>
        <div class="toast-message">${message}</div>
    `;
    
    container.appendChild(toast);
    
    // Animate in
    setTimeout(() => toast.classList.add('active'), 10);
    
    // Animate out
    setTimeout(() => {
        toast.classList.remove('active');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

function showDeleteModal(id, name) {
    currentDeleteId = id;
    productNameEl.textContent = name;
    modal.classList.add('active');
}

function hideDeleteModal() {
    modal.classList.remove('active');
    currentDeleteId = null;
}

confirmBtn.addEventListener('click', async () => {
    if (!currentDeleteId) return;
    
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
    
    try {
        const response = await fetch('api/product_delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: currentDeleteId })
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            hideDeleteModal();
            showToast(result.message, 'success');
            // Delay reload to let user see toast
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showToast(result.message, 'error');
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Hapus Sekarang';
        }
    } catch (err) {
        showToast('Terjadi kesalahan sistem.', 'error');
        confirmBtn.disabled = false;
        confirmBtn.textContent = 'Hapus Sekarang';
    }
});

// Close modal on click outside
window.onclick = function(event) {
    if (event.target == modal) {
        hideDeleteModal();
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
