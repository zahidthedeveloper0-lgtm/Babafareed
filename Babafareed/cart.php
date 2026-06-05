<?php
// ============================================================
// Baba Fareed Restaurant — Cart Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'My Cart';

// ---- AJAX: Add to Cart ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');

    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'redirect' => SITE_URL . '/login.php']);
        exit;
    }

    $action    = $_POST['action'];
    $item_id   = trim($_POST['item_id'] ?? '');
    $item_name = trim($_POST['item_name'] ?? '');
    $price     = (float)($_POST['price'] ?? 0);
    $qty       = max(1, (int)($_POST['qty'] ?? 1));

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if ($action === 'add') {
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$item_id] = ['name' => $item_name, 'price' => $price, 'qty' => $qty];
        }
    } elseif ($action === 'update') {
        if ($qty > 0 && isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['qty'] = $qty;
        }
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$item_id]);
    }

    echo json_encode([
        'success'    => true,
        'cart_count' => cart_count(),
        'cart_total' => cart_total(),
    ]);
    exit;
}

// Guest redirect for page view
if (!is_logged_in()) {
    set_flash('warning', 'Please login to view your cart.');
    header('Location: ' . SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// ---- Handle form updates (non-AJAX) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    verify_csrf();
    $qtys = $_POST['qty'] ?? [];
    foreach ($qtys as $id => $q) {
        $q = (int)$q;
        if ($q <= 0) unset($_SESSION['cart'][$id]);
        elseif (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]['qty'] = $q;
    }
    header('Location: ' . SITE_URL . '/cart.php');
    exit;
}

$cart  = $_SESSION['cart'] ?? [];
$total = cart_total();

require_once __DIR__ . '/includes/header.php';
?>
<meta name="site-url" content="<?= SITE_URL ?>">

<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">My Cart 🛍️</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <?php show_flash(); ?>

    <?php if (empty($cart)): ?>
    <!-- Empty Cart -->
    <div class="text-center py-5">
        <div style="font-size:6rem;margin-bottom:1rem">🛒</div>
        <h3 class="text-muted mb-3">Your cart is empty</h3>
        <p class="text-muted mb-4">Looks like you haven't added anything yet. Browse our delicious menu!</p>
        <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold btn-lg">
            <i class="fas fa-utensils me-2"></i>Browse Menu
        </a>
    </div>

    <?php else: ?>
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <form method="POST" action="">
                <?= csrf_field() ?>
                <div class="cart-table rounded-4 overflow-hidden shadow-sm mb-3">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $id => $item): ?>
                            <tr data-price="<?= $item['price'] ?>">
                                <td>
                                    <div class="fw-bold" style="color:var(--navy)"><?= e($item['name']) ?></div>
                                </td>
                                <td class="text-center"><?= fmt_price($item['price']) ?></td>
                                <td class="text-center">
                                    <div class="qty-control justify-content-center">
                                        <button type="button" class="qty-btn" data-action="dec">−</button>
                                        <input type="number" name="qty[<?= e($id) ?>]" class="qty-input"
                                            value="<?= (int)$item['qty'] ?>" min="1" max="99">
                                        <button type="button" class="qty-btn" data-action="inc">+</button>
                                    </div>
                                </td>
                                <td class="text-center fw-bold row-subtotal" style="color:var(--gold-dark)">
                                    <?= fmt_price($item['price'] * $item['qty']) ?>
                                </td>
                                <td class="text-center">
                                    <a href="?remove=<?= urlencode($id) ?>" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Remove this item?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold-outline">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                    <button type="submit" name="update_cart" class="btn btn-navy">
                        <i class="fas fa-sync me-2"></i>Update Cart
                    </button>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="order-summary">
                <h5><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                <?php foreach ($cart as $item): ?>
                <div class="summary-row">
                    <span><?= e($item['name']) ?> × <?= $item['qty'] ?></span>
                    <span><?= fmt_price($item['price'] * $item['qty']) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span id="cartTotal"><?= fmt_price($total) ?></span>
                </div>
                <div class="mt-1 mb-3">
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Delivery charges may apply</small>
                </div>
                <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-gold w-100 py-3">
                    <i class="fas fa-lock me-2"></i>Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php
    // Handle remove via GET
    if (isset($_GET['remove']) && !empty($_SESSION['cart'])) {
        $rid = $_GET['remove'];
        if (isset($_SESSION['cart'][$rid])) {
            unset($_SESSION['cart'][$rid]);
            header('Location: ' . SITE_URL . '/cart.php');
            exit;
        }
    }
    ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
