<?php
// api/get_notifications.php
header('Content-Type: application/json');
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$only_unread = isset($_GET['unread']) && $_GET['unread'] === '1';

try {
    $sql = "SELECT * FROM notifications WHERE user_id = :user_id";
    if ($only_unread) {
        $sql .= " AND is_read = FALSE";
    }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $user_id]);
    $notifications = $stmt->fetchAll();

    echo json_encode(['status' => 'success', 'data' => $notifications]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
