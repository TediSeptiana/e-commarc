<?php
// admin/api/product_update.php
header('Content-Type: application/json');
require_once __DIR__ . '/../../api/config.php';
require_once __DIR__ . '/../../api/auth_middleware.php';

// Ensure user is admin
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$productId = $_POST['product_id'] ?? null;
$name = $_POST['product_name'] ?? '';
$sku = $_POST['sku'] ?? '';
$price = $_POST['price'] ?? 0;
$categoryId = $_POST['category_id'] ?? null;
$description = $_POST['description'] ?? '';
$stock = $_POST['stock_quantity'] ?? 0;
$isActive = $_POST['is_active'] ?? 1;

if (!$productId || empty($name) || empty($sku)) {
    echo json_encode(['status' => 'error', 'message' => 'ID, Nama, dan SKU wajib diisi']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE products 
        SET product_name = :name, 
            sku = :sku, 
            price = :price, 
            category_id = :cat, 
            description = :desc, 
            stock_quantity = :stock, 
            is_active = :active,
            updated_at = CURRENT_TIMESTAMP
        WHERE product_id = :id
    ");
    
    $result = $stmt->execute([
        'name' => $name,
        'sku' => $sku,
        'price' => $price,
        'cat' => $categoryId,
        'desc' => $description,
        'stock' => $stock,
        'active' => $isActive,
        'id' => $productId
    ]);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil diperbarui!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui produk']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
