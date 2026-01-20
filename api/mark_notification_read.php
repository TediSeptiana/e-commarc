<?php
// api/mark_notification_read.php
header('Content-Type: application/json');
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$notification_id = $data['notification_id'] ?? null;

if (!$notification_id) {
    echo json_encode(['status' => 'error', 'message' => 'Notification ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE notification_id = :id AND user_id = :user_id");
    $stmt->execute([
        'id' => $notification_id,
        'user_id' => $_SESSION['user_id']
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Notification marked as read']);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
