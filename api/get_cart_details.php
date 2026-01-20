<?php
// api/get_cart_details.php
header('Content-Type: application/json');
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);
$productIds = $data['productIds'] ?? [];

if (empty($productIds)) {
    echo json_encode(['status' => 'success', 'data' => []]);
    exit;
}

// Ensure IDs are integers for safety
$productIds = array_map('intval', $productIds);
$placeholders = implode(',', array_fill(0, count($productIds), '?'));

try {
    $stmt = $pdo->prepare("
        SELECT p.product_id, p.product_name, p.price, p.product_slug, pi.image_url
        FROM products p
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
        WHERE p.product_id IN ($placeholders) AND p.is_active = 1
    ");
    $stmt->execute($productIds);
    $products = $stmt->fetchAll();

    // Format results
    foreach ($products as &$product) {
        $product['formatted_price'] = "Rp " . number_format($product['price'], 0, ',', '.');
    }

    echo json_encode([
        'status' => 'success',
        'data' => $products
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
