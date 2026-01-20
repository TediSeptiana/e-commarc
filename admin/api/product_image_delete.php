<?php
// admin/api/product_image_delete.php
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

if (!$imageId) {
    echo json_encode(['status' => 'error', 'message' => 'Image ID is required']);
    exit;
}

try {
    // Get image info first to delete file
    $stmt = $pdo->prepare("SELECT image_url, is_primary, product_id FROM product_images WHERE image_id = :id");
    $stmt->execute(['id' => $imageId]);
    $image = $stmt->fetch();

    if ($image) {
        $filePath = '../../' . $image['image_url'];
        
        // Delete from database
        $delStmt = $pdo->prepare("DELETE FROM product_images WHERE image_id = :id");
        $delStmt->execute(['id' => $imageId]);
        
        // Delete from filesystem
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // If the deleted image was primary, set another one as primary if exists
        if ($image['is_primary']) {
            $nextImgStmt = $pdo->prepare("SELECT image_id FROM product_images WHERE product_id = :pid LIMIT 1");
            $nextImgStmt->execute(['pid' => $image['product_id']]);
            $nextId = $nextImgStmt->fetchColumn();
            
            if ($nextId) {
                $setPrimaryStmt = $pdo->prepare("UPDATE product_images SET is_primary = 1 WHERE image_id = :id");
                $setPrimaryStmt->execute(['id' => $nextId]);
            }
        }

        echo json_encode(['status' => 'success', 'message' => 'Gambar berhasil dihapus']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gambar tidak ditemukan']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
