<?php
// ============================================================
// Baba Fareed Restaurant — Profile Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

require_role('user');
$page_title = 'My Profile';
$success = $error = '';

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([current_user_id()]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $new_pass = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name) {
        $error = 'Name cannot be empty.';
    } elseif ($new_pass && strlen($new_pass) < 8) {
        $error = 'New password must be at least 8 characters.';
    } elseif ($new_pass && $new_pass !== $confirm) {
        $error = 'New passwords do not match.';
    } elseif ($new_pass) {
        $cur_pass = $_POST['current_password'] ?? '';
        if (!password_verify($cur_pass, $user['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            $hash = password_hash($new_pass, PASSWORD_BCRYPT);
            $pdo->prepare('UPDATE users SET name=?, phone=?, password=? WHERE id=?')
                ->execute([$name, $phone, $hash, current_user_id()]);
            $_SESSION['user_name'] = $name;
            $success = 'Profile and password updated successfully!';
        }
    } else {
        $pdo->prepare('UPDATE users SET name=?, phone=? WHERE id=?')
            ->execute([$name, $phone, current_user_id()]);
        $_SESSION['user_name'] = $name;
        $success = 'Profile updated successfully!';
    }

    // Refresh user data
    $stmt->execute([current_user_id()]);
    $user = $stmt->fetch();
}

// Order stats
$total_orders = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE user_id=?');
$total_orders->execute([current_user_id()]);
$order_count = $total_orders->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">My Profile</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="auth-card text-center mb-4">
                <div style="width:90px;height:90px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2.5rem">
                    👤
                </div>
                <h5 class="fw-bold" style="color:var(--navy)"><?= e($user['name']) ?></h5>
                <p class="text-muted mb-2"><?= e($user['email']) ?></p>
                <span class="badge" style="background:var(--gold);color:var(--navy-dark);text-transform:capitalize"><?= e($user['role']) ?></span>
                <hr>
                <div class="row g-2 text-center mt-2">
                    <div class="col-6">
                        <div class="fw-bold" style="font-size:1.5rem;color:var(--gold-dark)"><?= $order_count ?></div>
                        <small class="text-muted">Total Orders</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold" style="font-size:1.5rem;color:var(--gold-dark)"><?= date('Y', strtotime($user['created_at'])) ?></div>
                        <small class="text-muted">Member Since</small>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <a href="<?= SITE_URL ?>/order-history.php" class="btn btn-gold-outline">
                    <i class="fas fa-history me-2"></i>View Order History
                </a>
                <a href="<?= SITE_URL ?>/menu.php" class="btn btn-navy">
                    <i class="fas fa-utensils me-2"></i>Browse Menu
                </a>
                <a href="<?= SITE_URL ?>/logout.php" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="col-lg-8">
            <?php if ($success): ?>
            <div class="alert alert-success mb-4"><i class="fas fa-check-circle me-2"></i><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?></div>
            <?php endif; ?>

            <div class="auth-card mb-4">
                <h5 class="fw-bold mb-4" style="color:var(--navy)"><i class="fas fa-user-edit me-2 text-gold"></i>Edit Profile</h5>
                <form method="POST" action="">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="bf-label">Full Name</label>
                            <input type="text" name="name" class="bf-input" required value="<?= e($user['name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Email Address</label>
                            <input type="email" class="bf-input" value="<?= e($user['email']) ?>" disabled>
                            <small class="text-muted">Email cannot be changed</small>
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Phone Number</label>
                            <input type="text" name="phone" class="bf-input" value="<?= e($user['phone'] ?? '') ?>" placeholder="03xx xxxxxxx">
                        </div>
                    </div>
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3" style="color:var(--navy)"><i class="fas fa-lock me-2 text-gold"></i>Change Password <small class="text-muted fw-normal">(leave blank to keep current)</small></h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="bf-label">Current Password</label>
                            <input type="password" name="current_password" class="bf-input" placeholder="Enter current password">
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">New Password</label>
                            <input type="password" name="new_password" class="bf-input" placeholder="Min. 8 characters" minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="bf-input" placeholder="Re-enter new password">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-gold px-5 py-2">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
