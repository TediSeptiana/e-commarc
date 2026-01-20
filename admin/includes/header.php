<?php
// admin/includes/header.php
require_once __DIR__ . '/../../api/auth_middleware.php';
checkAdmin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Admin Dashboard'; ?> | E-Comarche</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="fas fa-shopping-bag"></i>
                <span>E-Comarche</span>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="<?php echo $currentPage == 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="products.php" class="<?php echo $currentPage == 'products' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Produk
                </a>
                <a href="orders.php" class="<?php echo $currentPage == 'orders' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Pesanan
                </a>
                <a href="users.php" class="<?php echo $currentPage == 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Pengguna
                </a>
                <div class="sidebar-divider"></div>
                <a href="../logout.php" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-left">
                    <h2><?php echo $pageTitle ?? 'Dashboard'; ?></h2>
                </div>
                <div class="top-bar-right">
                    <div class="admin-profile">
                        <span>Halo, <?php echo $_SESSION['username']; ?></span>
                        <div class="avatar"><i class="fas fa-user-shield"></i></div>
                    </div>
                </div>
            </header>
            <div class="content-wrapper">
