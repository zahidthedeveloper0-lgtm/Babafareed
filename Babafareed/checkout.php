<?php
// ============================================================
// Baba Fareed Restaurant — Checkout Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

require_role('user');

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    set_flash('warning', 'Your cart is empty. Please add items first.');
    header('Location: ' . SITE_URL . '/menu.php');
    exit;
}

$page_title = 'Checkout';
$error = '';
$order_id = null;
$payment = 'cod';

// Load user info for pre-fill
$user_stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$user_stmt->execute([current_user_id()]);
$user = $user_stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $del_name    = trim($_POST['delivery_name'] ?? '');
    $del_phone   = trim($_POST['delivery_phone'] ?? '');
    $del_address = trim($_POST['delivery_address'] ?? '');
    $notes       = trim($_POST['notes'] ?? '');
    $payment     = $_POST['payment_method'] ?? 'cod';
    $allowed_payments = array_keys(payment_methods());

    if (!$del_name || !$del_phone || !$del_address) {
        $error = 'Please fill in all delivery details.';
    } elseif (!in_array($payment, $allowed_payments, true)) {
        $error = 'Please select a valid payment method.';
    } else {
        $total = cart_total();

        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare('INSERT INTO orders (user_id, total_amount, delivery_name, delivery_phone, delivery_address, notes, payment_method, status) VALUES (?,?,?,?,?,?,?,"pending")');
            $ins->execute([current_user_id(), $total, $del_name, $del_phone, $del_address, $notes, $payment]);
            $order_id = $pdo->lastInsertId();

            $ins_item = $pdo->prepare('INSERT INTO order_items (order_id, item_name, unit_price, quantity, subtotal) VALUES (?,?,?,?,?)');
            foreach ($cart as $item) {
                $ins_item->execute([$order_id, $item['name'], $item['price'], $item['qty'], $item['price'] * $item['qty']]);
            }
            $pdo->commit();
            unset($_SESSION['cart']); // Clear cart
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Order could not be placed. Please try again.';
            $order_id = null;
        }
    }
}

$total = cart_total();
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">Checkout</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/cart.php">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">

    <?php if ($order_id): ?>
    <!-- ===== SUCCESS ===== -->
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <div style="font-size:5rem;margin-bottom:1rem;animation:float 3s ease-in-out infinite">🎉</div>
            <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-size:2rem">Order Placed Successfully!</h2>
            <p class="text-muted mb-3">Thank you! Your order <strong>#<?= $order_id ?></strong> has been received and is being prepared.</p>
            <div class="p-4 rounded-3 mb-4 text-start" style="background:var(--off-white);border:2px solid var(--gold)">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Order ID</span>
                    <strong>#<?= $order_id ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Status</span>
                    <?= status_badge('pending') ?>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Payment</span>
                    <strong><?= e(payment_method_label($payment)) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Call us</span>
                    <a href="tel:03133377848"><?= RESTAURANT_PHONE ?></a>
                </div>
            </div>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?= SITE_URL ?>/order-history.php" class="btn btn-gold">
                    <i class="fas fa-history me-2"></i>Track Orders
                </a>
                <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold-outline">
                    <i class="fas fa-utensils me-2"></i>Order Again
                </a>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- ===== FORM ===== -->
    <?php if ($error): ?>
    <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Delivery Form -->
        <div class="col-lg-7">
            <div class="auth-card">
                <h4 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:700;margin-bottom:1.5rem">
                    <i class="fas fa-map-marker-alt text-gold me-2"></i>Delivery Details
                </h4>
                <form method="POST" action="" id="checkoutForm">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="bf-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="delivery_name" class="bf-input" required
                                value="<?= e($_POST['delivery_name'] ?? $user['name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="delivery_phone" class="bf-input" required
                                value="<?= e($_POST['delivery_phone'] ?? $user['phone'] ?? '') ?>"
                                placeholder="03xx xxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Delivery Address <span class="text-danger">*</span></label>
                            <textarea name="delivery_address" class="bf-input" rows="3" required
                                placeholder="House/Flat No., Street, Area, City"><?= e($_POST['delivery_address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Special Instructions <span class="text-muted">(optional)</span></label>
                            <textarea name="notes" class="bf-input" rows="2"
                                placeholder="Extra chilli, no onion, ring bell twice..."><?= e($_POST['notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="auth-card mt-4">
                <h4 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:700;margin-bottom:1.25rem">
                    <i class="fas fa-wallet text-gold me-2"></i>Payment Method
                </h4>
                <div class="payment-methods">
                    <?php foreach (payment_methods() as $key => $method): ?>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="<?= e($key) ?>" form="checkoutForm"
                            <?= ($_POST['payment_method'] ?? 'cod') === $key ? 'checked' : '' ?> required>
                        <span class="payment-option-body">
                            <span class="payment-option-icon"><i class="fas <?= e($method['icon']) ?>"></i></span>
                            <span class="payment-option-text">
                                <strong><?= e($method['label']) ?></strong>
                                <small><?= e($method['desc']) ?></small>
                            </span>
                            <span class="payment-option-check"><i class="fas fa-check-circle"></i></span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" form="checkoutForm" class="btn btn-gold w-100 py-3 mt-3" id="placeBtn">
                    <i class="fas fa-check-circle me-2"></i>Place Order — <?= fmt_price($total) ?>
                </button>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-5">
            <div class="order-summary">
                <h5><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                <?php foreach ($cart as $item): ?>
                <div class="summary-row">
                    <span><?= e($item['name']) ?> <small class="text-muted">×<?= $item['qty'] ?></small></span>
                    <span><?= fmt_price($item['price'] * $item['qty']) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="summary-row">
                    <span class="text-muted">Delivery</span>
                    <span class="text-success fw-bold">Free</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span><?= fmt_price($total) ?></span>
                </div>
                <hr>
                <div class="summary-row">
                    <span class="text-muted">Payment</span>
                    <span class="fw-bold" style="color:var(--navy)">Cash on Delivery</span>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted mt-2" style="font-size:.85rem">
                    <i class="fas fa-money-bill-wave text-success"></i>
                    <span>Pay with cash when your order arrives</span>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('checkoutForm').addEventListener('submit', () => {
        const btn = document.getElementById('placeBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Placing order...';
        btn.disabled = true;
    });
    </script>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
