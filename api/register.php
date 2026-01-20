<?php
// api/register.php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$full_name = $_POST['full_name'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Basic validation
if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi']);
    exit;
}

if ($password !== $confirm_password) {
    echo json_encode(['status' => 'error', 'message' => 'Konfirmasi password tidak cocok']);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(['status' => 'error', 'message' => 'Password minimal 8 karakter']);
    exit;
}

try {
    // Check if email or username already exists
    $checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email OR username = :username");
    $checkStmt->execute(['email' => $email, 'username' => $username]);
    
    if ($checkStmt->fetch()) {
        echo json_encode(['status' => 'error', 'message' => 'Username atau Email sudah terdaftar']);
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $pdo->prepare("
        INSERT INTO users (full_name, username, email, password_hash, role_id) 
        VALUES (:full_name, :username, :email, :password_hash, 2)
    ");
    
    $result = $stmt->execute([
        'full_name' => $full_name,
        'username' => $username,
        'email' => $email,
        'password_hash' => $password_hash
    ]);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Registrasi berhasil! Silakan masuk.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mendaftarkan akun.']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
