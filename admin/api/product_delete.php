<?php
// admin/api/product_delete.php
header('Content-Type: application/json');
require_once __DIR__ . '/../../api/config.php';

session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$productId = $data['id'] ?? null;

if (!$productId) {
    echo json_encode(['status' => 'error', 'message' => 'ID Produk tidak ditemukan']);
    exit;
}

try {
    // Perform Soft Delete (Deactivate)
    // We set is_active to 0 instead of hard deleting to preserve order history
    $stmt = $pdo->prepare("UPDATE products SET is_active = 0, updated_at = CURRENT_TIMESTAMP WHERE product_id = :id");
    $result = $stmt->execute(['id' => $productId]);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil dinonaktifkan!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menonaktifkan produk']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
