<?php
// ============================================================
// Baba Fareed Restaurant — Shared Header + Navbar
// ============================================================
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$cart_count = cart_count();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(get_setting($pdo ?? null, 'meta_description', 'Baba Fareed Restaurant — Authentic Pakistani BBQ, Karahi, Chinese food in North Karachi. Open 7 PM – 2 AM.') ?? '') ?>">
    <title><?= isset($page_title) ? e($page_title) . ' | ' : '' ?><?= SITE_NAME ?></title>

    <!-- MDB Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css"/>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍽️</text></svg>">
</head>
<body>

<!-- Announcement Banner -->
<?php
$announcement = '';
if (!empty($pdo)) {
    try { $announcement = get_setting($pdo, 'announcement'); } catch(Exception $e) {}
}
if ($announcement): ?>
<div id="announcement-bar" class="announcement-bar text-center py-2">
    <small><?= e($announcement) ?></small>
    <button class="btn-close btn-close-white btn-sm ms-3" onclick="document.getElementById('announcement-bar').style.display='none'"></button>
</div>
<?php endif; ?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top bf-navbar" id="mainNav">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= SITE_URL ?>/">
            <span class="brand-icon">🍽️</span>
            <span class="brand-text">
                <span class="brand-main">Baba Fareed</span>
                <span class="brand-sub">Restaurant</span>
            </span>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler border-0" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarContent">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page==='index'?'active':'' ?>" href="<?= SITE_URL ?>/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page==='menu'?'active':'' ?>" href="<?= SITE_URL ?>/menu.php">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page==='about'?'active':'' ?>" href="<?= SITE_URL ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page==='contact'?'active':'' ?>" href="<?= SITE_URL ?>/contact.php">Contact</a>
                </li>
                <?php if (can_access_admin()): ?>
                <li class="nav-item">
                    <a class="nav-link text-warning <?= str_starts_with($current_page,'admin/')|| str_starts_with($_SERVER['PHP_SELF'],'/Babafareed/admin/')?'active':'' ?>" href="<?= SITE_URL ?>/admin/dashboard.php">
                        <i class="fas fa-cog me-1"></i>Admin
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Right side: Cart + Auth -->
            <div class="d-flex align-items-center gap-3">
                <!-- Cart -->
                <a href="<?= SITE_URL ?>/cart.php" class="cart-btn position-relative" title="View Cart">
                    <i class="fas fa-shopping-bag fa-lg"></i>
                    <?php if ($cart_count > 0): ?>
                    <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold" id="cart-badge">
                        <?= $cart_count ?>
                    </span>
                    <?php else: ?>
                    <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold d-none" id="cart-badge">0</span>
                    <?php endif; ?>
                </a>

                <!-- Auth -->
                <?php if (is_logged_in()): ?>
                <div class="dropdown">
                    <a class="btn btn-gold-outline btn-sm dropdown-toggle" href="#" data-mdb-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i><?= current_user_name() ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-dark">
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/order-history.php"><i class="fas fa-history me-2"></i>My Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="btn btn-gold-outline btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i>Login
                </a>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-gold btn-sm">
                    Register
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Main content starts -->
<main>
