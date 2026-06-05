<?php
// ============================================================
// Admin Sidebar Partial — shared across all admin pages
// ============================================================
$admin_page = basename($_SERVER['PHP_SELF'], '.php');
$admin_dir  = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="admin-sidebar d-none d-lg-flex flex-column">
    <div class="admin-logo">
        <div style="font-size:1.75rem;margin-bottom:.25rem">🍽️</div>
        <div class="brand">Baba Fareed</div>
        <div style="font-size:.7rem;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.15em">Admin Panel</div>
    </div>

    <div class="admin-nav-section">Main</div>
    <a href="<?= SITE_URL ?>/admin/dashboard.php" class="admin-nav-item <?= $admin_page==='dashboard'?'active':'' ?>">
        <i class="fas fa-home"></i>Dashboard
    </a>
    <a href="<?= SITE_URL ?>/admin/orders.php" class="admin-nav-item <?= $admin_page==='orders'?'active':'' ?>">
        <i class="fas fa-receipt"></i>Orders
    </a>
    <a href="<?= SITE_URL ?>/admin/users.php" class="admin-nav-item <?= $admin_page==='users'?'active':'' ?>">
        <i class="fas fa-users"></i>Users
    </a>

    <div class="admin-nav-section">Catalogue</div>
    <a href="<?= SITE_URL ?>/admin/menu-items.php" class="admin-nav-item <?= $admin_page==='menu-items'?'active':'' ?>">
        <i class="fas fa-utensils"></i>Menu Items
    </a>
    <a href="<?= SITE_URL ?>/admin/categories.php" class="admin-nav-item <?= $admin_page==='categories'?'active':'' ?>">
        <i class="fas fa-th-large"></i>Categories
    </a>
    <a href="<?= SITE_URL ?>/admin/deals.php" class="admin-nav-item <?= $admin_page==='deals'?'active':'' ?>">
        <i class="fas fa-tag"></i>Deals
    </a>

    <div class="admin-nav-section">System</div>
    <a href="<?= SITE_URL ?>/admin/settings.php" class="admin-nav-item <?= $admin_page==='settings'?'active':'' ?>">
        <i class="fas fa-cog"></i>Settings
    </a>
    <a href="<?= SITE_URL ?>/" class="admin-nav-item">
        <i class="fas fa-external-link-alt"></i>View Site
    </a>
    <a href="<?= SITE_URL ?>/logout.php" class="admin-nav-item" style="color:rgba(255,100,100,.8)">
        <i class="fas fa-sign-out-alt"></i>Logout
    </a>

    <div class="mt-auto p-3 text-center" style="font-size:.72rem;color:rgba(255,255,255,.3);border-top:1px solid rgba(255,255,255,.08);margin-top:2rem;padding-top:1rem!important">
        Logged in as <strong style="color:var(--gold)"><?= current_user_name() ?></strong><br>
        Role: <?= ucfirst(current_role()) ?>
    </div>
</div>
