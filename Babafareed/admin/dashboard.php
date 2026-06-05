<?php
// ============================================================
// Baba Fareed Restaurant — Admin Dashboard
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Admin Dashboard';

// KPI queries
$today = date('Y-m-d');
$kpis = [
    'orders_today'   => $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at)='$today'")->fetchColumn(),
    'orders_month'   => $pdo->query("SELECT COUNT(*) FROM orders WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")->fetchColumn(),
    'revenue_today'  => $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE DATE(created_at)='$today' AND status!='cancelled'")->fetchColumn(),
    'revenue_month'  => $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW()) AND status!='cancelled'")->fetchColumn(),
    'total_users'    => $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'new_users'      => $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at)='$today'")->fetchColumn(),
    'total_items'    => $pdo->query("SELECT COUNT(*) FROM menu_items WHERE status=1")->fetchColumn(),
    'pending_orders' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn(),
];

// Recent orders
$recent = $pdo->query(
    "SELECT o.*, u.name AS user_name FROM orders o
     JOIN users u ON u.id=o.user_id
     ORDER BY o.created_at DESC LIMIT 10"
)->fetchAll();

// Top 5 selling items
$top_items = $pdo->query(
    "SELECT oi.item_name, SUM(oi.quantity) AS total_sold, SUM(oi.subtotal) AS revenue
     FROM order_items oi
     JOIN orders o ON o.id=oi.order_id WHERE o.status!='cancelled'
     GROUP BY oi.item_name ORDER BY total_sold DESC LIMIT 5"
)->fetchAll();

// New messages
$new_msgs = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>

<style>
body { background: var(--gray-100); }
main { padding: 0; }
</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Dashboard</h2>
                <p class="text-muted mb-0">Welcome back, <?= current_user_name() ?>! Here's today's overview.</p>
            </div>
            <div class="text-muted"><?= date('l, d F Y') ?></div>
        </div>

        <!-- KPI Cards -->
        <div class="row g-4 mb-4 stagger">
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card position-relative">
                    <div class="kpi-icon">📦</div>
                    <div class="kpi-num"><?= $kpis['orders_today'] ?></div>
                    <div class="kpi-label">Orders Today</div>
                    <div class="text-muted mt-1" style="font-size:.8rem"><?= $kpis['orders_month'] ?> this month</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card position-relative" style="border-left-color:#28a745">
                    <div class="kpi-icon">💰</div>
                    <div class="kpi-num"><?= fmt_price($kpis['revenue_today']) ?></div>
                    <div class="kpi-label">Revenue Today</div>
                    <div class="text-muted mt-1" style="font-size:.8rem"><?= fmt_price($kpis['revenue_month']) ?> this month</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card position-relative" style="border-left-color:#17a2b8">
                    <div class="kpi-icon">👥</div>
                    <div class="kpi-num"><?= $kpis['total_users'] ?></div>
                    <div class="kpi-label">Total Customers</div>
                    <div class="text-muted mt-1" style="font-size:.8rem">+<?= $kpis['new_users'] ?> today</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="kpi-card position-relative" style="border-left-color:#ffc107">
                    <div class="kpi-icon">⏳</div>
                    <div class="kpi-num"><?= $kpis['pending_orders'] ?></div>
                    <div class="kpi-label">Pending Orders</div>
                    <div class="text-muted mt-1" style="font-size:.8rem"><?= $kpis['total_items'] ?> menu items active</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="bf-card" style="border-radius:var(--radius)">
                    <div class="d-flex justify-content-between align-items-center p-4 pb-0">
                        <h5 class="fw-bold mb-0" style="color:var(--navy)">Recent Orders</h5>
                        <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-gold-outline btn-sm">View All</a>
                    </div>
                    <div class="table-responsive p-4">
                        <table class="table table-hover" style="font-size:.875rem">
                            <thead style="background:var(--gray-100)">
                                <tr>
                                    <th>#ID</th><th>Customer</th><th>Delivery Location</th><th>Total</th><th>Status</th><th>Date</th><th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent as $o): ?>
                                <tr>
                                    <td class="fw-bold">#<?= $o['id'] ?></td>
                                    <td>
                                        <div class="fw-bold"><?= e($o['delivery_name']) ?></div>
                                        <small class="text-muted"><?= e($o['delivery_phone']) ?></small>
                                    </td>
                                    <td style="max-width:220px">
                                        <small class="text-muted d-block" title="<?= e($o['delivery_address']) ?>">
                                            <i class="fas fa-map-marker-alt text-gold me-1"></i><?= e($o['delivery_address']) ?>
                                        </small>
                                    </td>
                                    <td class="fw-bold" style="color:var(--gold-dark)"><?= fmt_price($o['total_amount']) ?></td>
                                    <td><?= status_badge($o['status']) ?></td>
                                    <td><?= date('d M, h:i A', strtotime($o['created_at'])) ?></td>
                                    <td>
                                        <a href="<?= SITE_URL ?>/admin/orders.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-gold-outline">Manage</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($recent)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Top Items + Quick Links -->
            <div class="col-lg-4">
                <div class="bf-card mb-4" style="border-radius:var(--radius)">
                    <div class="p-4 pb-0">
                        <h5 class="fw-bold mb-0" style="color:var(--navy)">🔥 Top Selling Items</h5>
                    </div>
                    <div class="p-4">
                        <?php if (empty($top_items)): ?>
                        <p class="text-muted">No sales data yet.</p>
                        <?php endif; ?>
                        <?php foreach ($top_items as $idx => $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span style="width:24px;height:24px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:800;color:var(--navy-dark)"><?= $idx+1 ?></span>
                                <span style="font-size:.875rem;font-weight:500"><?= e($item['item_name']) ?></span>
                            </div>
                            <span class="badge bg-navy"><?= $item['total_sold'] ?> sold</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bf-card" style="border-radius:var(--radius)">
                    <div class="p-4">
                        <h5 class="fw-bold mb-3" style="color:var(--navy)">Quick Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="<?= SITE_URL ?>/admin/menu-items.php?action=add" class="btn btn-gold"><i class="fas fa-plus me-2"></i>Add Menu Item</a>
                            <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-navy"><i class="fas fa-list me-2"></i>Manage Orders</a>
                            <a href="<?= SITE_URL ?>/admin/deals.php" class="btn btn-gold-outline"><i class="fas fa-tag me-2"></i>Manage Deals</a>
                            <?php if ($new_msgs > 0): ?>
                            <a href="<?= SITE_URL ?>/admin/messages.php" class="btn btn-outline-danger"><i class="fas fa-envelope me-2"></i><?= $new_msgs ?> New Messages</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
