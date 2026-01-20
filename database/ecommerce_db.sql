-- E-COMMERCE DATABASE MANAGEMENT SYSTEM
-- Consolidated Script

CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;

-- 1. TABEL UTAMA

-- Tabel Role (Admin/Customer)
CREATE TABLE roles (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Users
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    province VARCHAR(100),
    postal_code VARCHAR(10),
    profile_image VARCHAR(255),
    role_id INT DEFAULT 2, -- 1:admin, 2:customer
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

-- Admin-specific data
CREATE TABLE admin_profiles (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    department VARCHAR(100),
    access_level INT DEFAULT 1,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Kategori Produk
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    category_slug VARCHAR(120) UNIQUE NOT NULL,
    parent_category_id INT NULL,
    description TEXT,
    category_image VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

-- Cache untuk kategori (denormalized untuk performa)
CREATE TABLE category_cache (
    cache_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    product_count INT DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
);

-- Produk & Katalog
CREATE TABLE products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(255) NOT NULL,
    product_slug VARCHAR(300) UNIQUE NOT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) NULL,
    category_id INT,
    brand VARCHAR(100),
    weight DECIMAL(8,2),
    dimensions VARCHAR(100), -- "10x20x30"
    stock_quantity INT DEFAULT 0,
    low_stock_threshold INT DEFAULT 10,
    is_active BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

-- Gambar produk
CREATE TABLE product_images (
    image_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    image_url VARCHAR(500) NOT NULL,
    thumbnail_url VARCHAR(500),
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- Variasi produk (warna, ukuran, dll)
CREATE TABLE product_variations (
    variation_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    variation_type VARCHAR(50), -- 'color', 'size', 'model'
    variation_value VARCHAR(100), -- 'red', 'XL', '2024'
    additional_price DECIMAL(10,2) DEFAULT 0,
    sku_suffix VARCHAR(50),
    stock_quantity INT DEFAULT 0,
    image_id INT NULL,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (image_id) REFERENCES product_images(image_id) ON DELETE SET NULL
);

-- Rating & Komentar
CREATE TABLE ratings (
    rating_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    user_id INT,
    rating_value DECIMAL(2,1) CHECK (rating_value >= 1 AND rating_value <= 5),
    review_title VARCHAR(200),
    review_text TEXT,
    is_verified_purchase BOOLEAN DEFAULT FALSE,
    is_approved BOOLEAN DEFAULT TRUE, -- untuk moderasi
    helpful_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_product_user (product_id, user_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Rating summary cache (denormalized untuk performa)
CREATE TABLE rating_summary (
    summary_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT UNIQUE,
    average_rating DECIMAL(3,2),
    total_ratings INT DEFAULT 0,
    rating_1 INT DEFAULT 0,
    rating_2 INT DEFAULT 0,
    rating_3 INT DEFAULT 0,
    rating_4 INT DEFAULT 0,
    rating_5 INT DEFAULT 0,
    last_calculated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- Komentar pada review
CREATE TABLE review_comments (
    comment_id INT PRIMARY KEY AUTO_INCREMENT,
    rating_id INT,
    user_id INT,
    comment_text TEXT,
    is_admin_reply BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rating_id) REFERENCES ratings(rating_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Transaksi & Pembeli
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded') DEFAULT 'pending',
    total_amount DECIMAL(12,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    shipping_address TEXT,
    billing_address TEXT,
    notes TEXT,
    estimated_delivery DATE,
    delivered_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    variation_id INT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    FOREIGN KEY (variation_id) REFERENCES product_variations(variation_id) ON DELETE SET NULL
);

-- Statistik pembeli per produk
CREATE TABLE product_buyer_stats (
    stat_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    total_sold INT DEFAULT 0,
    total_buyers INT DEFAULT 0,
    monthly_sold INT DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- 2. SISTEM CACHE & PERFORMANCE

-- Cache untuk halaman produk populer
CREATE TABLE product_cache (
    cache_key VARCHAR(100) PRIMARY KEY,
    cache_data JSON NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Session management
CREATE TABLE user_sessions (
    session_id VARCHAR(128) PRIMARY KEY,
    user_id INT,
    session_data TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Search index untuk produk
CREATE TABLE product_search_index (
    index_id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT,
    search_text TEXT,
    FULLTEXT INDEX idx_search (search_text),
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- 3. SISTEM BACKUP & AUDIT

-- Log perubahan data penting
CREATE TABLE audit_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    table_name VARCHAR(100),
    record_id INT,
    action ENUM('INSERT', 'UPDATE', 'DELETE'),
    old_data JSON,
    new_data JSON,
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    FOREIGN KEY (changed_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Backup metadata
CREATE TABLE backup_history (
    backup_id INT PRIMARY KEY AUTO_INCREMENT,
    backup_filename VARCHAR(255),
    backup_type ENUM('full', 'incremental', 'partial'),
    backup_size BIGINT,
    status ENUM('success', 'failed', 'pending'),
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id)
);

-- Tabel untuk data yang dihapus (soft delete archive)
CREATE TABLE deleted_data_archive (
    archive_id INT PRIMARY KEY AUTO_INCREMENT,
    original_table VARCHAR(100),
    original_id INT,
    archived_data JSON,
    deleted_by INT,
    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reason TEXT,
    FOREIGN KEY (deleted_by) REFERENCES users(user_id)
);

-- 4. INDEKS UNTUK PERFORMANCE

CREATE INDEX idx_product_category ON products(category_id, is_active);
CREATE INDEX idx_product_price ON products(price, is_active);
CREATE INDEX idx_order_user ON orders(user_id, created_at);
CREATE INDEX idx_rating_product ON ratings(product_id, is_approved);
CREATE INDEX idx_product_stock ON products(stock_quantity, is_active);
CREATE INDEX idx_user_email ON users(email, is_active);
CREATE INDEX idx_order_status ON orders(order_status, payment_status);
CREATE INDEX idx_created_at ON products(created_at);
CREATE INDEX idx_product_slug ON products(product_slug);

-- 5. VIEWS & STORED PROCEDURES

-- View untuk Dashboard Admin
CREATE VIEW admin_dashboard_stats AS
SELECT 
    (SELECT COUNT(DISTINCT user_id) FROM users) as total_users,
    (SELECT COUNT(DISTINCT product_id) FROM products) as total_products,
    (SELECT COUNT(DISTINCT order_id) FROM orders) as total_orders,
    (SELECT SUM(CASE WHEN order_status = 'delivered' THEN total_amount ELSE 0 END) FROM orders) as total_revenue,
    (SELECT AVG(rating_value) FROM ratings) as avg_site_rating,
    (SELECT SUM(quantity) FROM order_items) as total_items_sold;

CREATE VIEW product_performance_view AS
SELECT 
    p.product_id,
    p.product_name,
    p.price,
    p.stock_quantity,
    COALESCE(pbs.total_sold, 0) as total_sold,
    COALESCE(rs.average_rating, 0) as avg_rating,
    COALESCE(rs.total_ratings, 0) as total_ratings,
    p.view_count
FROM products p
LEFT JOIN product_buyer_stats pbs ON p.product_id = pbs.product_id
LEFT JOIN rating_summary rs ON p.product_id = rs.product_id
WHERE p.is_active = TRUE;

-- Stored Procedure untuk Update Stock
DELIMITER //
CREATE PROCEDURE UpdateProductStock(
    IN p_product_id INT,
    IN p_quantity_change INT,
    IN p_variation_id INT DEFAULT NULL
)
BEGIN
    DECLARE current_stock INT;
    
    START TRANSACTION;
    
    IF p_variation_id IS NOT NULL THEN
        -- Update stock variasi
        SELECT stock_quantity INTO current_stock 
        FROM product_variations 
        WHERE variation_id = p_variation_id FOR UPDATE;
        
        UPDATE product_variations 
        SET stock_quantity = stock_quantity + p_quantity_change
        WHERE variation_id = p_variation_id;
        
        -- Update total stock produk
        UPDATE products p
        SET p.stock_quantity = (
            SELECT SUM(stock_quantity)
            FROM product_variations
            WHERE product_id = p_product_id
        )
        WHERE p.product_id = p_product_id;
    ELSE
        -- Update stock produk utama
        UPDATE products 
        SET stock_quantity = stock_quantity + p_quantity_change
        WHERE product_id = p_product_id;
    END IF;
    
    COMMIT;
END//
DELIMITER ;

-- Helper for Trigger (UpdateRatingSummary)
DELIMITER //
CREATE PROCEDURE UpdateRatingSummary(IN p_product_id INT)
BEGIN
    INSERT INTO rating_summary (product_id, average_rating, total_ratings, rating_1, rating_2, rating_3, rating_4, rating_5)
    SELECT 
        product_id,
        AVG(rating_value),
        COUNT(*),
        SUM(CASE WHEN rating_value = 1 THEN 1 ELSE 0 END),
        SUM(CASE WHEN rating_value = 2 THEN 1 ELSE 0 END),
        SUM(CASE WHEN rating_value = 3 THEN 1 ELSE 0 END),
        SUM(CASE WHEN rating_value = 4 THEN 1 ELSE 0 END),
        SUM(CASE WHEN rating_value = 5 THEN 1 ELSE 0 END)
    FROM ratings
    WHERE product_id = p_product_id
    ON DUPLICATE KEY UPDATE 
        average_rating = VALUES(average_rating),
        total_ratings = VALUES(total_ratings),
        rating_1 = VALUES(rating_1),
        rating_2 = VALUES(rating_2),
        rating_3 = VALUES(rating_3),
        rating_4 = VALUES(rating_4),
        rating_5 = VALUES(rating_5),
        last_calculated = CURRENT_TIMESTAMP;
END//
DELIMITER ;

-- Helper for Trigger (UpdateBuyerStats)
DELIMITER //
CREATE PROCEDURE UpdateBuyerStats(IN p_order_id INT)
BEGIN
    INSERT INTO product_buyer_stats (product_id, total_sold, total_buyers, monthly_sold)
    SELECT 
        oi.product_id,
        SUM(oi.quantity),
        COUNT(DISTINCT o.user_id),
        SUM(oi.quantity)
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.order_id
    WHERE o.order_id = p_order_id
    GROUP BY oi.product_id
    ON DUPLICATE KEY UPDATE 
        total_sold = total_sold + VALUES(total_sold),
        total_buyers = total_buyers + VALUES(total_buyers), -- This is simplistic, but okay for schema
        monthly_sold = monthly_sold + VALUES(monthly_sold),
        last_updated = CURRENT_TIMESTAMP;
END//
DELIMITER ;

-- 6. TRIGGERS FOR DATA INTEGRITY

DELIMITER //
CREATE TRIGGER after_rating_insert
AFTER INSERT ON ratings
FOR EACH ROW
BEGIN
    CALL UpdateRatingSummary(NEW.product_id);
END//

CREATE TRIGGER after_rating_update
AFTER UPDATE ON ratings
FOR EACH ROW
BEGIN
    CALL UpdateRatingSummary(NEW.product_id);
END//

-- Trigger untuk update buyer stats
CREATE TRIGGER after_order_complete
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.order_status = 'delivered' AND OLD.order_status != 'delivered' THEN
        CALL UpdateBuyerStats(NEW.order_id);
    END IF;
END//
DELIMITER ;

-- 7. CONFIGURASI BACKUP OTOMATIS (EVENTS)

SET GLOBAL event_scheduler = ON;

DELIMITER //
CREATE EVENT IF NOT EXISTS daily_backup_log
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO
BEGIN
    INSERT INTO backup_history (backup_type, status, notes)
    VALUES ('partial', 'pending', 'Daily automated backup');
END//

CREATE EVENT IF NOT EXISTS cleanup_old_cache
ON SCHEDULE EVERY 1 HOUR
DO
BEGIN
    DELETE FROM product_cache WHERE expires_at < NOW();
    DELETE FROM user_sessions WHERE last_activity < DATE_SUB(NOW(), INTERVAL 7 DAY);
END//
DELIMITER ;
