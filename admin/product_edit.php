<?php
// admin/product_edit.php
$pageTitle = 'Edit Produk';
$currentPage = 'products';
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/includes/header.php';

$productId = $_GET['id'] ?? null;
$product = null;

if ($productId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :id");
        $stmt->execute(['id' => $productId]);
        $product = $stmt->fetch();
        
        // Fetch product images
        $imgStmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = :id ORDER BY display_order ASC");
        $imgStmt->execute(['id' => $productId]);
        $productImages = $imgStmt->fetchAll();
        
        $catStmt = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
        $categories = $catStmt->fetchAll();
    } catch (PDOException $e) {
        echo "<div class='alert error'>Error: " . $e->getMessage() . "</div>";
    }
}

if (!$product) {
    echo "<div class='alert error'>Produk tidak ditemukan.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>

<div class="data-card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3>Edit Produk: <?php echo htmlspecialchars($product['product_name']); ?></h3>
        <a href="products.php" class="btn-link"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div style="padding: 25px;">
        <form id="editProductForm" class="admin-form">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            
            <div class="stats-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 0;">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nama Produk</label>
                    <input type="text" name="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required 
                           style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">SKU</label>
                    <input type="text" name="sku" value="<?php echo htmlspecialchars($product['sku']); ?>" required
                           style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                </div>
            </div>

            <div class="stats-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 0;">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Kategori</label>
                    <select name="category_id" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['category_id']; ?>" <?php echo $product['category_id'] == $cat['category_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Harga (Rp)</label>
                    <input type="number" name="price" value="<?php echo $product['price']; ?>" required
                           style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Deskripsi</label>
                <textarea name="description" rows="5" required 
                          style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; resize: vertical;"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="stats-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Stok</label>
                    <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" required
                           style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Status</label>
                    <select name="is_active" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                        <option value="1" <?php echo $product['is_active'] ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?php echo !$product['is_active'] ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div id="editMessage" style="margin-bottom: 20px; padding: 10px; border-radius: 8px; display: none;"></div>

            <button type="submit" class="cta-btn" style="width: 100%; padding: 12px;">Simpan Perubahan</button>
        </form>

        <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">

        <!-- Image Management Section -->
        <div class="image-management-section">
            <h4 style="margin-bottom: 20px; font-weight: 600;">Media Produk</h4>
            
            <div class="image-grid" id="imageGrid">
                <?php foreach ($productImages as $img): ?>
                    <div class="image-card <?php echo $img['is_primary'] ? 'primary' : ''; ?>" data-id="<?php echo $img['image_id']; ?>">
                        <?php if ($img['is_primary']): ?>
                            <span class="primary-badge">UTAMA</span>
                        <?php endif; ?>
                        <img src="../<?php echo htmlspecialchars($img['image_url']); ?>" alt="Produk Image">
                        <div class="image-actions">
                            <?php if (!$img['is_primary']): ?>
                                <button class="image-action-btn btn-set-primary" onclick="setPrimaryImage(<?php echo $img['image_id']; ?>)" title="Set sebagai Utama">
                                    <i class="fas fa-star"></i>
                                </button>
                            <?php endif; ?>
                            <button class="image-action-btn btn-del-img" onclick="deleteImage(<?php echo $img['image_id']; ?>)" title="Hapus Gambar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="upload-area" onclick="document.getElementById('imageInput').click()">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Klik atau drop gambar ke sini untuk upload</p>
                <p style="font-size: 0.8rem; margin-top: 5px;">Maksimal 2MB (JPG, PNG, WEBP)</p>
                <input type="file" id="imageInput" multiple accept="image/*" onchange="uploadImages(this.files)">
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('editProductForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = document.getElementById('editMessage');
    const formData = new FormData(e.target);
    
    msg.style.display = 'none';
    
    try {
        const response = await fetch('api/product_update.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            msg.style.display = 'block';
            msg.style.backgroundColor = '#dcfce7';
            msg.style.color = '#166534';
            msg.textContent = result.message;
            setTimeout(() => window.location.href = 'products.php', 1500);
        } else {
            msg.style.display = 'block';
            msg.style.backgroundColor = '#fee2e2';
            msg.style.color = '#991b1b';
            msg.textContent = result.message;
        }
    } catch (err) {
        msg.style.display = 'block';
        msg.style.backgroundColor = '#fee2e2';
        msg.style.color = '#991b1b';
        msg.textContent = 'Terjadi kesalahan sistem.';
    }
});

async function uploadImages(files) {
    if (!files.length) return;
    
    const formData = new FormData();
    formData.append('product_id', '<?php echo $productId; ?>');
    for (let i = 0; i < files.length; i++) {
        formData.append('images[]', files[i]);
    }

    try {
        const response = await fetch('api/product_images_upload.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            showToast(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(result.message, 'error');
        }
    } catch (err) {
        showToast('Gagal upload gambar', 'error');
    }
}

async function setPrimaryImage(imageId) {
    try {
        const response = await fetch('api/product_image_set_primary.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image_id: imageId, product_id: '<?php echo $productId; ?>' })
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            showToast(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(result.message, 'error');
        }
    } catch (err) {
        showToast('Gagal update status gambar', 'error');
    }
}

async function deleteImage(imageId) {
    if (!confirm('Hapus gambar ini?')) return;
    
    try {
        const response = await fetch('api/product_image_delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image_id: imageId })
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            showToast(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(result.message, 'error');
        }
    } catch (err) {
        showToast('Gagal menghapus gambar', 'error');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
