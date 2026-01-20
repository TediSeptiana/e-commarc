<?php
// index.php
require_once 'api/config.php';
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
$history = [];

if ($isLoggedIn) {
    try {
        $stmt = $pdo->prepare("
            SELECT o.order_number, o.total_amount, o.order_status, o.created_at
            FROM orders o
            WHERE o.user_id = :user_id
            ORDER BY o.created_at DESC
            LIMIT 3
        ");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $history = $stmt->fetchAll();
    } catch (PDOException $e) {
        // Silently fail or log
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Comarche | Premium Shopping Experience</title>
    <meta name="description" content="Belanja produk premium gadget, fashion, dan kebutuhan rumah tangga hanya di E-Comarche. Murah, cepat, dan terpercaya.">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i> E-Comarche
            </a>
            
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari produk impianmu di sini...">
            </div>

            <nav class="nav-actions">
                <a href="cart.php" class="cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </a>
                <a href="notifications.php" class="nav-link" title="Notifikasi"><i class="far fa-bell"></i></a>
                
                <div style="width: 1px; height: 24px; background: var(--border-color);"></div>
                
                <?php if ($isLoggedIn): ?>
                    <div class="user-menu" style="display: flex; align-items: center; gap: 15px;">
                        <span class="nav-link" style="color: var(--primary-color); font-weight: 600;">
                            Halo, <?php echo htmlspecialchars($username); ?>
                        </span>
                        <a href="profile.php" class="nav-link" title="Profil Saya"><i class="far fa-user-circle" style="font-size: 1.2rem;"></i></a>
                        <?php if ($_SESSION['role_id'] == 1): ?>
                            <a href="admin/index.php" class="nav-link" title="Admin Panel"><i class="fas fa-user-shield"></i></a>
                        <?php endif; ?>
                        <a href="logout.php" class="nav-link" title="Keluar"><i class="fas fa-sign-out-alt"></i></a>
                    </div>
                <?php else: ?>
                    <a href="login.html" class="nav-link">Masuk</a>
                    <a href="register.html" class="cta-btn" style="padding: 8px 16px;">Daftar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <!-- User History Section (Only for Login) -->
        <?php if ($isLoggedIn && !empty($history)): ?>
        <section class="user-summary" style="margin-bottom: 30px; animation: fadeIn 0.5s ease-out;">
            <div class="section-title">
                <h2>Aktivitas Terakhirmu</h2>
                <a href="profile.php#history" class="see-all">Semua Riwayat</a>
            </div>
            <div class="history-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <?php foreach ($history as $order): ?>
                <div class="history-card" style="background: white; padding: 20px; border-radius: 12px; border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-size: 0.9rem; color: var(--text-dim);">#<?php echo $order['order_number']; ?></h4>
                        <p style="font-weight: 700; margin: 5px 0;">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                        <small style="color: var(--text-dim);"><?php echo date('d M Y', strtotime($order['created_at'])); ?></small>
                    </div>
                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; text-transform: capitalize;">
                        <?php echo $order['order_status']; ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-slide active" style="background-image: url('assets/img/hero/banner1.jpg'); background-color: #03AC0E;">
                <div class="hero-overlay">
                    <div class="hero-text">
                        <h1>Gadget Masa Depan</h1>
                        <p>Dapatkan penawaran terbaik untuk teknologi terbaru.</p>
                        <a href="#" class="cta-btn">Cek Sekarang</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <div class="section-title">
            <h2>Kategori Pilihan</h2>
            <a href="#" class="see-all">Lihat Semua</a>
        </div>
        <section class="categories-grid">
            <a href="#" class="category-card">
                <i class="fas fa-laptop category-icon"></i>
                <span>Elektronik</span>
            </a>
            <a href="#" class="category-card">
                <i class="fas fa-tshirt category-icon"></i>
                <span>Fashion</span>
            </a>
            <a href="#" class="category-card">
                <i class="fas fa-couch category-icon"></i>
                <span>Rumah Tangga</span>
            </a>
            <a href="#" class="category-card">
                <i class="fas fa-dumbbell category-icon"></i>
                <span>Olahraga</span>
            </a>
            <a href="#" class="category-card">
                <i class="fas fa-gamepad category-icon"></i>
                <span>Gaming</span>
            </a>
            <a href="#" class="category-card">
                <i class="fas fa-baby category-icon"></i>
                <span>Ibu & Bayi</span>
            </a>
        </section>

        <!-- Products -->
        <div class="section-title">
            <h2>Rekomendasi Untukmu</h2>
            <a href="#" class="see-all">Lihat Semua</a>
        </div>
        <div id="product-container" class="products-grid">
            <!-- Products will be loaded via JS or PHP -->
            <div style="padding: 40px; text-align: center; grid-column: 1/-1;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: var(--primary-color);"></i>
                <p style="margin-top: 10px; color: var(--text-dim);">Memuat produk terbaik untukmu...</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>E-Comarche</h3>
                <ul class="footer-links">
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Official Store</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Bantuan</h3>
                <ul class="footer-links">
                    <li><a href="#">Customer Care</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; 2026 E-Comarche. Built with love by Antigravity.
        </div>
    </footer>

    <script src="assets/js/index.js"></script>
</body>
</html>
