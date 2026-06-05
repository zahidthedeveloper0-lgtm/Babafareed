<?php
// ============================================================
// Baba Fareed Restaurant — Shared Utility Functions
// ============================================================

/** Format price in Pakistani Rupees */
function fmt_price(float $amount): string {
    return 'Rs. ' . number_format($amount, 0);
}

/** XSS-safe output */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/** Generate and store CSRF token */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Output hidden CSRF input field */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Verify CSRF token on POST */
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        die('CSRF token mismatch. <a href="javascript:history.back()">Go back</a>.');
    }
}

/** Order status badge HTML */
function status_badge(string $status): string {
    $map = [
        'pending'          => ['warning',  '⏳ Pending'],
        'confirmed'        => ['info',     '✅ Confirmed'],
        'preparing'        => ['primary',  '👨‍🍳 Preparing'],
        'out_for_delivery' => ['secondary','🛵 On the Way'],
        'delivered'        => ['success',  '🎉 Delivered'],
        'cancelled'        => ['danger',   '❌ Cancelled'],
    ];
    [$color, $label] = $map[$status] ?? ['secondary', ucfirst($status)];
    return '<span class="badge bg-' . $color . '">' . $label . '</span>';
}

/** Payment method label */
function payment_method_label(string $method): string {
    $map = [
        'cod' => 'Cash on Delivery',
    ];
    return $map[$method] ?? ucfirst(str_replace('_', ' ', $method));
}

/** Available checkout payment methods */
function payment_methods(): array {
    return [
        'cod' => [
            'label' => 'Cash on Delivery',
            'desc'  => 'Pay with cash when your order arrives at your door.',
            'icon'  => 'fa-money-bill-wave',
        ],
    ];
}

/** Cart helpers */
function cart_count(): int {
    $cart = $_SESSION['cart'] ?? [];
    return array_sum(array_column($cart, 'qty'));
}

function cart_total(): float {
    $cart = $_SESSION['cart'] ?? [];
    return array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
}

/** Handle image upload — returns relative path or null */
function handle_upload(string $field, string $subfolder): ?string {
    if (empty($_FILES[$field]['tmp_name'])) return null;
    $file   = $_FILES[$field];
    $allowed_mime = ['image/jpeg','image/png','image/webp'];
    $finfo  = finfo_open(FILEINFO_MIME_TYPE);
    $mime   = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed_mime))  return null;
    if ($file['size'] > MAX_UPLOAD_MB * 1024 * 1024) return null;
    $ext    = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];
    $fname  = bin2hex(random_bytes(16)) . '.' . $ext;
    $dir    = UPLOAD_DIR . $subfolder . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    move_uploaded_file($file['tmp_name'], $dir . $fname);
    return $subfolder . '/' . $fname;
}

/** Get a setting value from DB */
function get_setting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare('SELECT setting_val FROM settings WHERE setting_key = ? LIMIT 1');
    $stmt->execute([$key]);
    return $stmt->fetchColumn() ?: $default;
}

/** Flash message helpers */
function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function show_flash(): void {
    $f = get_flash();
    if ($f) {
        echo '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
            . e($f['msg'])
            . '<button type="button" class="btn-close" data-mdb-dismiss="alert"></button></div>';
    }
}

/** Paginate helper */
function paginate(int $total, int $per_page, int $current_page): array {
    $pages = (int)ceil($total / $per_page);
    $offset = ($current_page - 1) * $per_page;
    return ['pages' => $pages, 'offset' => $offset];
}
