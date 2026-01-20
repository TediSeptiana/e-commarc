<?php
// admin/api/product_images_upload.php
header('Content-Type: application/json');
require_once __DIR__ . '/../../api/config.php';
require_once __DIR__ . '/../../api/auth_middleware.php';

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
if (!$productId) {
    echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
    exit;
}

if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
    echo json_encode(['status' => 'error', 'message' => 'No files uploaded']);
    exit;
}

$uploadDir = '../../assets/img/products/';
$dbDir = 'assets/img/products/';
$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
$maxSize = 2 * 1024 * 1024; // 2MB

$successCount = 0;
$errors = [];

foreach ($_FILES['images']['name'] as $key => $name) {
    $tmpName = $_FILES['images']['tmp_name'][$key];
    $type = $_FILES['images']['type'][$key];
    $size = $_FILES['images']['size'][$key];
    $error = $_FILES['images']['error'][$key];

    if ($error !== UPLOAD_ERR_OK) {
        $errors[] = "Error uploading $name";
        continue;
    }

    if (!in_array($type, $allowedTypes)) {
        $errors[] = "$name: Invalid file type";
        continue;
    }

    if ($size > $maxSize) {
        $errors[] = "$name: File too large (max 2MB)";
        continue;
    }

    $extension = pathinfo($name, PATHINFO_EXTENSION);
    $fileName = uniqid('prod_' . $productId . '_') . '.' . $extension;
    $targetFile = $uploadDir . $fileName;
    $dbPath = $dbDir . $fileName;

    if (move_uploaded_file($tmpName, $targetFile)) {
        try {
            // Check if product already has images
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM product_images WHERE product_id = :id");
            $checkStmt->execute(['id' => $productId]);
            $hasImages = $checkStmt->fetchColumn() > 0;

            $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url, is_primary) VALUES (:pid, :url, :primary)");
            $stmt->execute([
                'pid' => $productId,
                'url' => $dbPath,
                'primary' => $hasImages ? 0 : 1 // Set as primary if it's the first image
            ]);
            $successCount++;
        } catch (PDOException $e) {
            $errors[] = "$name: Database error";
            unlink($targetFile); // Delete uploaded file if DB fails
        }
    } else {
        $errors[] = "Failed to move $name";
    }
}

if ($successCount > 0) {
    echo json_encode([
        'status' => 'success', 
        'message' => "$successCount gambar berhasil diupload",
        'errors' => $errors
    ]);
} else {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Gagal mengupload gambar',
        'errors' => $errors
    ]);
}
