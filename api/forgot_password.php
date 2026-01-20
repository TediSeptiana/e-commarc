<?php
// api/forgot_password.php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$email = $_POST['email'] ?? '';
$new_password = $_POST['new_password'] ?? '';

if (empty($email) || empty($new_password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email dan password baru wajib diisi']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password_hash = :hash WHERE user_id = :id");
        $update->execute(['hash' => $hash, 'id' => $user['user_id']]);

        echo json_encode([
            'status' => 'success', 
            'message' => 'Password berhasil diperbarui!'
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Email tidak ditemukan']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
