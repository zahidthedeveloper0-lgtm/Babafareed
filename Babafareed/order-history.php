<?php
// ============================================================
// Baba Fareed Restaurant — Order History Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

require_role('user');
$page_title = 'My Orders';

$stmt = $pdo->prepare(
    'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC'
);
$stmt->execute([current_user_id()]);
$orders = $stmt->fetchAll();

// Pre-fetch items for all orders
$order_items = [];
if (!empty($orders)) {
    $ids = array_column($orders, 'id');
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $si  = $pdo->prepare("SELECT * FROM order_items WHERE order_id IN ($in)");
    $si->execute($ids);
    foreach ($si->fetchAll() as $oi) {
        $order_items[$oi['order_id']][] = $oi;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">My Orders</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">My Orders</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">

    <?php if (empty($orders)): ?>
    <div class="text-center py-5">
        <div style="font-size:5rem;margin-bottom:1rem">📦</div>
        <h3 class="text-muted mb-3">No orders yet</h3>
        <p class="text-muted mb-4">You haven't placed any orders. Start with our menu!</p>
        <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold btn-lg">
            <i class="fas fa-utensils me-2"></i>Browse Menu
        </a>
    </div>
    <?php else: ?>

    <p class="text-muted mb-4">You have placed <strong><?= count($orders) ?></strong> order<?= count($orders) !== 1 ? 's' : '' ?>.</p>

    <div class="accordion" id="ordersAccordion">
        <?php foreach ($orders as $idx => $order): ?>
        <div class="mb-3 rounded-4 overflow-hidden shadow-sm" style="border:1px solid var(--gray-200)">
            <!-- Header -->
            <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> d-flex justify-content-between align-items-center w-100 p-4"
                style="background:#fff;border:none;cursor:pointer;gap:1rem"
                type="button" data-mdb-toggle="collapse" data-mdb-target="#order-<?= $order['id'] ?>">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span style="font-size:1.5rem">🧾</span>
                    <div class="text-start">
                        <div class="fw-bold" style="color:var(--navy)">Order #<?= $order['id'] ?></div>
                        <div class="text-muted" style="font-size:.85rem"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 ms-auto">
                    <span class="fw-bold" style="color:var(--gold-dark)"><?= fmt_price($order['total_amount']) ?></span>
                    <?= status_badge($order['status']) ?>
                </div>
            </button>

            <!-- Body -->
            <div id="order-<?= $order['id'] ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>">
                <div class="p-4 pt-0" style="background:#fff;border-top:1px solid var(--gray-200)">

                    <!-- Order Items -->
                    <h6 class="fw-bold mb-3" style="color:var(--navy)">Items Ordered</h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm" style="font-size:.9rem">
                            <thead style="background:var(--gray-100)">
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order_items[$order['id']] ?? [] as $oi): ?>
                                <tr>
                                    <td><?= e($oi['item_name']) ?></td>
                                    <td class="text-center"><?= $oi['quantity'] ?></td>
                                    <td class="text-center"><?= fmt_price($oi['unit_price']) ?></td>
                                    <td class="text-end fw-bold"><?= fmt_price($oi['subtotal']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr style="background:var(--gray-100)">
                                    <td colspan="3" class="text-end fw-bold">Total</td>
                                    <td class="text-end fw-bold" style="color:var(--gold-dark)"><?= fmt_price($order['total_amount']) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Delivery Info -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="background:var(--gray-100);border-radius:10px;padding:1rem">
                                <div class="fw-bold mb-1" style="font-size:.85rem;color:var(--navy)"><i class="fas fa-map-marker-alt me-1 text-gold"></i>Delivery Address</div>
                                <div style="font-size:.875rem;color:var(--text-muted)"><?= e($order['delivery_name']) ?><br><?= e($order['delivery_phone']) ?><br><?= e($order['delivery_address']) ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="background:var(--gray-100);border-radius:10px;padding:1rem">
                                <div class="fw-bold mb-1" style="font-size:.85rem;color:var(--navy)"><i class="fas fa-wallet me-1 text-gold"></i>Payment Method</div>
                                <div style="font-size:.875rem;color:var(--text-muted)"><?= e(payment_method_label($order['payment_method'] ?? 'cod')) ?></div>
                            </div>
                        </div>
                        <?php if ($order['notes']): ?>
                        <div class="col-12">
                            <div style="background:var(--gray-100);border-radius:10px;padding:1rem">
                                <div class="fw-bold mb-1" style="font-size:.85rem;color:var(--navy)"><i class="fas fa-sticky-note me-1 text-gold"></i>Notes</div>
                                <div style="font-size:.875rem;color:var(--text-muted)"><?= e($order['notes']) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
