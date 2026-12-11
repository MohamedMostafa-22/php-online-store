<?php
// ============================================================
// includes/header.php - Site Header Template
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

$cartItemCount = cartCount($pdo);
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ── Top Bar ──────────────────────────────────────────── -->
<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <small><i class="bi bi-truck me-1"></i>Free shipping on orders over $50</small>
        <small><i class="bi bi-telephone me-1"></i>Support: 1-800-SHOPZONE</small>
    </div>
</div>

<!-- ── Main Navbar ──────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="<?= SITE_URL ?>/">
            <i class="bi bi-bag-heart-fill"></i> <?= SITE_NAME ?>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <!-- Search Bar -->
            <form class="d-flex mx-auto search-form" action="<?= SITE_URL ?>/products.php" method="GET">
                <div class="input-group">
                    <input class="form-control" type="search" name="search"
                           placeholder="Search products..."
                           value="<?= e($_GET['search'] ?? '') ?>">
                    <button class="btn btn-search" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <!-- Nav Links -->
            <ul class="navbar-nav ms-3 align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>"
                       href="<?= SITE_URL ?>/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'products.php' ? 'active' : '' ?>"
                       href="<?= SITE_URL ?>/products.php">Shop</a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'orders.php' ? 'active' : '' ?>"
                           href="<?= SITE_URL ?>/user/orders.php">My Orders</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <?= e($_SESSION['user_name'] ?? 'Account') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/profile.php">
                                <i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/orders.php">
                                <i class="bi bi-box-seam me-2"></i>Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm ms-2"
                           href="<?= SITE_URL ?>/register.php">Sign Up</a>
                    </li>
                <?php endif; ?>

                <!-- Cart -->
                <li class="nav-item ms-2">
                    <a class="btn btn-primary btn-cart" href="<?= SITE_URL ?>/cart.php">
                        <i class="bi bi-cart3"></i>
                        <?php if ($cartItemCount > 0): ?>
                            <span class="cart-badge"><?= $cartItemCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ── Flash Messages ────────────────────────────────────── -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="container mt-3">
    <?php
        $type = $flash['type'] === 'error' ? 'danger' : $flash['type'];
        echo '<div class="alert alert-' . e($type) . ' alert-dismissible fade show">'
           . '<i class="bi bi-info-circle me-2"></i>' . e($flash['message'])
           . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    ?>
</div>
<?php endif; ?>

<!-- ── Page Content Starts ──────────────────────────────── -->
<main class="main-content">
