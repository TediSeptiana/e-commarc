<?php
// api/auth_middleware.php
session_start();

function checkAdmin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.html');
        exit;
    }

    if ($_SESSION['role_id'] != 1) { // 1 is Admin
        header('Location: ../index.php?error=unauthorized');
        exit;
    }
}
?>
