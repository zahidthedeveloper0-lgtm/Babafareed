<?php
// ============================================================
// Baba Fareed Restaurant — Admin Orders Management
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Manage Orders';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    verify_csrf();
    $oid    = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $allowed = ['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'];
    if (in_array($status, $allowed)) {
        $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$status, $oid]);
        set_flash('success', "Order #$oid status updated to " . ucfirst($status) . '.');
    }
    header('Location: ' . SITE_URL . '/admin/orders.php');
    exit;
}

// Filters
$filter_status = $_GET['status'] ?? '';
$search        = trim($_GET['q'] ?? '');
$page          = max(1, (int)($_GET['page'] ?? 1));
$per_page      = 15;

$where   = [];
$params  = [];

if ($filter_status) { $where[] = 'o.status = ?'; $params[] = $filter_status; }
if ($search)        { $where[] = '(o.id = ? OR u.name LIKE ? OR o.delivery_phone LIKE ? OR o.delivery_address LIKE ?)'; $params[] = (int)$search; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total_count = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN users u ON u.id=o.user_id $where_sql");
$total_count->execute($params);
$total = $total_count->fetchColumn();

['pages' => $pages, 'offset' => $offset] = paginate($total, $per_page, $page);

$stmt = $pdo->prepare(
    "SELECT o.*, u.name AS user_name, u.email AS user_email
     FROM orders o JOIN users u ON u.id=o.user_id
     $where_sql ORDER BY o.created_at DESC LIMIT $per_page OFFSET $offset"
);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Fetch items for displayed orders
$order_items = [];
if (!empty($orders)) {
    $ids = array_column($orders, 'id');
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $si  = $pdo->prepare("SELECT * FROM order_items WHERE order_id IN ($in)");
    $si->execute($ids);
    foreach ($si->fetchAll() as $oi) $order_items[$oi['order_id']][] = $oi;
}

$statuses = ['pending','confirmed','preparing','out_for_delivery','delivered','cancelled'];

include __DIR__ . '/../includes/header.php';
?>
<style>body{background:var(--gray-100)} main{padding:0}</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Orders</h2>
                <p class="text-muted mb-0"><?= number_format($total) ?> order<?= $total!=1?'s':'' ?> found</p>
            </div>
        </div>
        <?php show_flash(); ?>

        <!-- Filters -->
        <div class="bf-card p-3 mb-4" style="border-radius:var(--radius)">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="q" class="bf-input" placeholder="Search by ID, name, phone, address…" value="<?= e($search) ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="bf-input">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $s): ?>
                        <option value="<?= $s ?>" <?= $filter_status===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-gold" type="submit"><i class="fas fa-search me-1"></i>Filter</button>
                    <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-gold-outline ms-1">Reset</a>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bf-card" style="border-radius:var(--radius);overflow:hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.875rem">
                    <thead style="background:var(--navy);color:#fff">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Customer</th>
                            <th>Delivery Location</th>
                            <th>Payment</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="ps-4 fw-bold" style="color:var(--navy)">#<?= $o['id'] ?></td>
                        <td>
                            <div class="fw-bold"><?= e($o['delivery_name']) ?></div>
                            <small class="text-muted"><?= e($o['delivery_phone']) ?></small>
                        </td>
                        <td style="max-width:240px">
                            <small class="text-muted d-block" title="<?= e($o['delivery_address']) ?>">
                                <i class="fas fa-map-marker-alt text-gold me-1"></i><?= e($o['delivery_address']) ?>
                            </small>
                            <?php if (!empty($o['notes'])): ?>
                            <small class="text-muted d-block mt-1"><em>Note: <?= e($o['notes']) ?></em></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= e(payment_method_label($o['payment_method'] ?? 'cod')) ?></span></td>
                        <td>
                            <?php foreach ($order_items[$o['id']] ?? [] as $oi): ?>
                            <div style="font-size:.8rem"><?= e($oi['item_name']) ?> ×<?= $oi['quantity'] ?></div>
                            <?php endforeach; ?>
                        </td>
                        <td class="fw-bold" style="color:var(--gold-dark)"><?= fmt_price($o['total_amount']) ?></td>
                        <td><?= status_badge($o['status']) ?></td>
                        <td><?= date('d M Y<br>h:i A', strtotime($o['created_at'])) ?></td>
                        <td>
                            <form method="POST" class="d-flex gap-1 align-items-center">
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status" class="bf-input" style="padding:.3rem .6rem;font-size:.8rem;min-width:130px">
                                    <?php foreach ($statuses as $s): ?>
                                    <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-gold btn-sm">✓</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-5">No orders found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <nav class="mt-3">
            <ul class="pagination">
                <?php for ($p = 1; $p <= $pages; $p++): ?>
                <li class="page-item <?= $p==$page?'active':'' ?>">
                    <a class="page-link" href="?page=<?= $p ?>&status=<?= urlencode($filter_status) ?>&q=<?= urlencode($search) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
