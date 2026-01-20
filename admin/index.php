<?php
// admin/index.php
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/includes/header.php';

try {
    // Fetch stats from view
    $statsStmt = $pdo->query("SELECT * FROM admin_dashboard_stats");
    $stats = $statsStmt->fetch();

    // Fetch recent orders
    $ordersStmt = $pdo->query("
        SELECT o.order_id, o.order_number, u.username, o.total_amount, o.order_status, o.created_at
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        ORDER BY o.created_at DESC
        LIMIT 5
    ");
    $recentOrders = $ordersStmt->fetchAll();
} catch (PDOException $e) {
    $stats = ['total_users' => 0, 'total_products' => 0, 'total_orders' => 0, 'total_revenue' => 0];
    $recentOrders = [];
}
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon icon-blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3>Total Pengguna</h3>
            <p><?php echo number_format($stats['total_users']); ?></p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-green"><i class="fas fa-box"></i></div>
        <div class="stat-info">
            <h3>Total Produk</h3>
            <p><?php echo number_format($stats['total_products']); ?></p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-purple"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-info">
            <h3>Pesanan Baru</h3>
            <p><?php echo number_format($stats['total_orders']); ?></p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-orange"><i class="fas fa-dollar-sign"></i></div>
        <div class="stat-info">
            <h3>Pendapatan</h3>
            <p>Rp <?php echo number_format($stats['total_revenue'] ?? 0, 0, ',', '.'); ?></p>
        </div>
    </div>
</div>

<div class="data-card">
    <div class="card-header">
        <h3>Pesanan Terbaru</h3>
        <a href="orders.php" class="btn-link">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="5" style="text-align:center;">Belum ada pesanan</td></tr>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['order_number']; ?></strong></td>
                            <td><?php echo $order['username']; ?></td>
                            <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                            <td><span class="status-badge status-<?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
