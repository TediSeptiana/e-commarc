<?php
// admin/api/product_image_set_primary.php
header('Content-Type: application/json');
require_once __DIR__ . '/../../api/config.php';
require_once __DIR__ . '/../../api/auth_middleware.php';

session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$imageId = $data['image_id'] ?? null;
$productId = $data['product_id'] ?? null;

if (!$imageId || !$productId) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Reset all images for this product to not primary
    $stmt1 = $pdo->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = :pid");
    $stmt1->execute(['pid' => $productId]);

    // Set selected image as primary
    $stmt2 = $pdo->prepare("UPDATE product_images SET is_primary = 1 WHERE image_id = :id AND product_id = :pid");
    $stmt2->execute(['id' => $imageId, 'pid' => $productId]);

    $pdo->commit();
    echo json_encode(['status' => 'success', 'message' => 'Gambar utama berhasil diperbarui']);
} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
