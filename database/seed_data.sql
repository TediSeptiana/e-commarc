-- dummy_data.sql
USE ecommerce_db;

-- 1. Roles
INSERT INTO roles (role_id, role_name) VALUES 
(1, 'admin'),
(2, 'customer')
ON DUPLICATE KEY UPDATE role_name = VALUES(role_name);

-- 2. Users (Passwords are 'password123' hashed)
INSERT INTO users (user_id, username, email, password_hash, full_name, role_id) VALUES 
(1, 'admin_user', 'admin@ecomarch.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 1),
(2, 'johndoe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 2),
(3, 'janedoe', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Doe', 2),
(4, 'bobsmit', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob Smith', 2)
ON DUPLICATE KEY UPDATE username = VALUES(username);

-- 3. Categories
INSERT INTO categories (category_id, category_name, category_slug, description) VALUES 
(1, 'Electronics', 'electronics', 'Gadgets and electronics'),
(2, 'Fashion', 'fashion', 'Clothing and accessories'),
(3, 'Home & Living', 'home-living', 'Furniture and home decor'),
(4, 'Beauty', 'beauty', 'Skincare and cosmetics')
ON DUPLICATE KEY UPDATE category_name = VALUES(category_name);

-- 4. Products
INSERT INTO products (product_id, product_name, product_slug, sku, price, category_id, stock_quantity, is_active, is_featured) VALUES 
(1, 'Smartphone X1', 'smartphone-x1', 'MOBI-001', 5999000.00, 1, 50, 1, 1),
(2, 'Wireless Headphones', 'wireless-headphones', 'AUDIO-001', 1200000.00, 1, 100, 1, 1),
(3, 'Cotton T-Shirt', 'cotton-t-shirt', 'CLOTH-001', 150000.00, 2, 200, 1, 0),
(4, 'Ceramic Vase', 'ceramic-vase', 'HOME-001', 350000.00, 3, 30, 1, 0),
(5, 'Skin Hydrating Serum', 'hydrating-serum', 'BEAUTY-001', 250000.00, 4, 75, 1, 1)
ON DUPLICATE KEY UPDATE product_name = VALUES(product_name);

-- 5. Product Images
INSERT INTO product_images (product_id, image_url, is_primary) VALUES 
(1, 'assets/img/products/phone.jpg', 1),
(2, 'assets/img/products/headphones.jpg', 1),
(3, 'assets/img/products/tshirt.jpg', 1),
(4, 'assets/img/products/vase.jpg', 1),
(5, 'assets/img/products/serum.jpg', 1)
ON DUPLICATE KEY UPDATE image_url = VALUES(image_url);

-- 6. Orders
INSERT INTO orders (order_id, order_number, user_id, total_amount, order_status, payment_status) VALUES 
(1, 'ORD-2024001', 2, 6149000.00, 'delivered', 'paid'),
(2, 'ORD-2024002', 3, 1200000.00, 'processing', 'paid')
ON DUPLICATE KEY UPDATE order_number = VALUES(order_number);

-- 7. Order Items
INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES 
(1, 1, 1, 5999000.00, 5999000.00),
(1, 3, 1, 150000.00, 150000.00),
(2, 2, 1, 1200000.00, 1200000.00)
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity);

-- 8. Ratings
INSERT INTO ratings (product_id, user_id, rating_value, review_title, review_text) VALUES 
(1, 2, 5.0, 'Amazing Phone', 'Blown away by the performance.'),
(1, 3, 4.0, 'Great value', 'Actually very good for the price.')
ON DUPLICATE KEY UPDATE rating_value = VALUES(rating_value);
