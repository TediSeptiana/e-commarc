<?php
// profile.php
require_once 'api/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :id");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    $orderStmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = :id ORDER BY created_at DESC");
    $orderStmt->execute(['id' => $_SESSION['user_id']]);
    $history = $orderStmt->fetchAll();
} catch (PDOException $e) {
    die("Database Error");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | E-Comarche</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-container { max-width: 800px; margin: 40px auto; padding: 20px; }
        .profile-header { background: white; padding: 30px; border-radius: 20px; box-shadow: var(--shadow-md); display: flex; align-items: center; gap: 30px; margin-bottom: 30px; }
        .profile-avatar { width: 100px; height: 100px; background: var(--background-gray); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--text-dim); border: 4px solid var(--primary-color); }
        .profile-info h1 { margin-bottom: 5px; font-size: 1.8rem; }
        .profile-section { background: white; padding: 25px; border-radius: 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px; }
        .profile-section h3 { margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: var(--text-main); }
        .info-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color); }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: var(--text-dim); font-weight: 500; }
        .info-value { font-weight: 600; }
    </style>
</head>
<body style="background-color: var(--background-gray);">

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i> E-Comarche
            </a>
            <div class="nav-actions">
                <a href="cart.php" class="cart-btn" style="color: var(--text-main); font-size: 1.2rem; position: relative;">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <a href="notifications.php" class="nav-link" title="Notifikasi"><i class="far fa-bell"></i></a>
                <a href="index.php" class="nav-link">Beranda</a>
                <a href="logout.php" class="cta-btn" style="padding: 8px 16px; background: #fee2e2; color: #991b1b;">Keluar</a>
            </div>
        </div>
    </header>

    <main class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="far fa-user"></i>
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user['full_name']); ?></h1>
                <p style="color: var(--text-dim);">@<?php echo htmlspecialchars($user['username']); ?></p>
                <span style="background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; margin-top: 10px; display: inline-block;">
                    Member Premium
                </span>
            </div>
        </div>

        <div class="profile-section">
            <h3><i class="fas fa-id-card" style="color: var(--primary-color);"></i> Informasi Pribadi</h3>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Telepon</span>
                <span class="info-value"><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-value"><?php echo htmlspecialchars($user['address'] ?: '-'); ?></span>
            </div>
        </div>

        <div id="history" class="profile-section">
            <h3><i class="fas fa-shopping-basket" style="color: var(--primary-color);"></i> Riwayat Pesanan</h3>
            <?php if (empty($history)): ?>
                <p style="text-align: center; color: var(--text-dim); padding: 20px;">Belum ada riwayat pesanan.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th style="padding: 10px 0;">No. Pesanan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $order): ?>
                        <tr>
                            <td style="padding: 15px 0;"><strong>#<?php echo $order['order_number']; ?></strong></td>
                            <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                            <td><span style="padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; background: #f1f5f9;"><?php echo $order['order_status']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <footer style="margin-top: 60px;">
        <div class="copyright">
            &copy; 2026 E-Comarche.
        </div>
    </footer>

</body>
</html>
