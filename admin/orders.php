<?php
// admin/orders.php
$pageTitle = 'Manajemen Pesanan';
$currentPage = 'orders';
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/includes/header.php';

try {
    $stmt = $pdo->query("
        SELECT o.*, u.username, u.email 
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        ORDER BY o.created_at DESC
    ");
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert error'>Error: " . $e->getMessage() . "</div>";
    $orders = [];
}
?>

<div class="data-card">
    <div class="card-header">
        <h3>Semua Pesanan</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status Pesanan</th>
                    <th>Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada pesanan</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['order_number']; ?></strong></td>
                            <td>
                                <?php echo $order['username']; ?><br>
                                <small class="text-muted"><?php echo $order['email']; ?></small>
                            </td>
                            <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $order['payment_status'] == 'paid' ? 'status-delivered' : 'status-pending'; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="order_detail.php?id=<?php echo $order['order_id']; ?>" class="text-info" title="Detail"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
