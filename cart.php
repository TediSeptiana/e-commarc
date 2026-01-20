<?php
// cart.php
require_once 'api/config.php';
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | E-Comarche</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-container { max-width: 1000px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 320px; gap: 30px; }
        .cart-items { background: white; border-radius: 16px; padding: 25px; box-shadow: var(--shadow-sm); }
        .cart-item { display: flex; align-items: center; gap: 20px; padding: 20px 0; border-bottom: 1px solid var(--border-color); position: relative; }
        .cart-item:last-child { border-bottom: none; }
        .cart-item-img { width: 100px; height: 100px; border-radius: 12px; object-fit: cover; background: #f8fafc; }
        .cart-item-info { flex-grow: 1; }
        .cart-item-info h3 { font-size: 1rem; margin-bottom: 5px; color: var(--text-main); }
        .cart-item-price { font-weight: 700; color: #F94D63; }
        .cart-item-actions { display: flex; align-items: center; gap: 15px; margin-top: 10px; }
        .qty-control { display: flex; align-items: center; border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; }
        .qty-btn { background: #f8fafc; border: none; padding: 5px 12px; cursor: pointer; transition: background 0.2s; }
        .qty-btn:hover { background: #e2e8f0; }
        .qty-val { padding: 5px 15px; font-weight: 600; font-size: 0.9rem; min-width: 45px; text-align: center; }
        .remove-btn { color: #94a3b8; border: none; background: none; cursor: pointer; font-size: 0.9rem; transition: color 0.2s; }
        .remove-btn:hover { color: #f87171; }
        
        .cart-summary { background: white; border-radius: 16px; padding: 25px; box-shadow: var(--shadow-sm); height: fit-content; position: sticky; top: 100px; }
        .cart-summary h3 { margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.95rem; }
        .summary-total { margin-top: 15px; padding-top: 15px; border-top: 2px dashed var(--border-color); font-weight: 800; font-size: 1.1rem; }
        .checkout-btn { width: 100%; margin-top: 25px; display: block; text-align: center; }
        
        @media (max-width: 768px) {
            .cart-container { grid-template-columns: 1fr; }
            .cart-summary { position: static; }
        }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i> E-Comarche
            </a>
            <div class="nav-actions">
                <a href="index.php" class="nav-link">Beranda</a>
                <?php if ($isLoggedIn): ?>
                    <span class="nav-link" style="color: var(--primary-color); font-weight: 600;">Halo, <?php echo htmlspecialchars($username); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="cart-container">
        <div class="cart-items" id="cartItemsList">
            <h2>Keranjang Belanja</h2>
            <div style="padding: 50px; text-align: center;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: var(--primary-color);"></i>
                <p style="margin-top: 15px; color: var(--text-dim);">Mengambil data keranjang...</p>
            </div>
        </div>

        <div class="cart-summary">
            <h3>Ringkasan Belanja</h3>
            <div id="summaryContent">
                <div class="summary-row">
                    <span>Total Barang</span>
                    <span id="totalItems">0</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total Harga</span>
                    <span id="totalPrice" style="color: #F94D63;">Rp 0</span>
                </div>
                <button class="cta-btn checkout-btn" id="checkoutBtn" disabled>Beli Sekarang</button>
            </div>
        </div>
    </main>

    <script src="assets/js/cart.js"></script>
</body>
</html>
