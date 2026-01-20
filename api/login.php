<?php
// api/login.php
header('Content-Type: application/json');
require_once 'config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$identity = $_POST['identity'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($identity) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Identity and password are required']);
    exit;
}

try {
    // Check if identity is email or username
    $stmt = $pdo->prepare("
        SELECT user_id, username, email, password_hash, full_name, role_id 
        FROM users 
        WHERE (email = :identity OR username = :identity) AND is_active = 1
    ");
    $stmt->execute(['identity' => $identity]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password_hash'])) {
            // Login success
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];

            // Update last login
            $updateStmt = $pdo->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE user_id = :id");
            $updateStmt->execute(['id' => $user['user_id']]);

            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['user_id'],
                    'username' => $user['username'],
                    'full_name' => $user['full_name']
                ]
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Password salah']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Username atau email tidak terdaftar']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
