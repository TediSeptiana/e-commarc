<?php
// api/get_products.php
header('Content-Type: application/json');
require_once 'config.php';

try {
    $stmt = $pdo->prepare("
        SELECT p.product_id, p.product_name, p.price, p.product_slug, 
               c.category_name, pi.image_url
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        LEFT JOIN product_images pi ON p.product_id = pi.product_id AND pi.is_primary = 1
        WHERE p.is_active = 1
        ORDER BY p.created_at DESC
        LIMIT 10
    ");
    $stmt->execute();
    $products = $stmt->fetchAll();

    // Format price and images for frontend
    foreach ($products as &$product) {
        $product['formatted_price'] = "Rp " . number_format($product['price'], 0, ',', '.');
        if (!$product['image_url']) {
            $product['image_url'] = ''; // UI will handle empty state
        }
    }

    echo json_encode([
        'status' => 'success',
        'data' => $products
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
