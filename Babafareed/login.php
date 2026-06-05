<?php
// ============================================================
// Baba Fareed Restaurant — Login Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Already logged in → redirect
if (is_logged_in()) {
    header('Location: ' . SITE_URL . '/');
    exit;
}

$page_title = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];

            // Role-based redirect
            $redirect = $_GET['redirect'] ?? '';
            if ($redirect && strpos($redirect, SITE_URL) === 0) {
                header('Location: ' . $redirect);
            } elseif ($user['role'] === 'admin' || $user['role'] === 'developer') {
                header('Location: ' . SITE_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . SITE_URL . '/');
            }
            exit;
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5" style="background:var(--off-white);min-height:80vh;display:flex;align-items:center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">

                <!-- Brand -->
                <div class="text-center mb-4">
                    <div style="font-size:3.5rem;margin-bottom:.5rem">🍽️</div>
                    <h1 class="auth-title" style="font-size:1.8rem">Welcome Back</h1>
                    <p class="text-muted">Sign in to your Baba Fareed account</p>
                </div>

                <div class="auth-card">
                    <?php if ($error): ?>
                    <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?></div>
                    <?php endif; ?>
                    <?php show_flash(); ?>

                    <form method="POST" action="" id="loginForm">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="bf-label" for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="bf-input" required autofocus
                                value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com">
                        </div>

                        <div class="mb-4">
                            <label class="bf-label" for="password">Password</label>
                            <div class="position-relative">
                                <input type="password" id="password" name="password" class="bf-input" required placeholder="••••••••">
                                <button type="button" class="position-absolute end-0 top-50 translate-middle-y border-0 bg-transparent pe-3"
                                    onclick="togglePwd('password', this)" title="Show/hide password">
                                    <i class="fas fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-3 mb-3" id="loginBtn">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>

                        <div class="text-center">
                            <span class="text-muted">Don't have an account?</span>
                            <a href="<?= SITE_URL ?>/register.php" class="fw-bold ms-1" style="color:var(--navy)">Register here</a>
                        </div>
                    </form>
                </div>

                <!-- Demo Credentials -->
                <div class="mt-4 p-3 rounded-3 text-center" style="background:rgba(198,40,40,0.06);border:1px dashed rgba(198,40,40,0.2)">
                    <small class="text-muted d-block mb-2"><strong>Demo Credentials</strong></small>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <button class="btn btn-sm btn-gold-outline" onclick="fillDemo('admin@babafareed.com')">Admin</button>
                        <button class="btn btn-sm btn-gold-outline" onclick="fillDemo('developer@babafareed.com')">Developer</button>
                        <button class="btn btn-sm btn-gold-outline" onclick="fillDemo('ahmed@example.com')">User</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { inp.type = 'password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
}
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'Admin@1234';
}
document.getElementById('loginForm').addEventListener('submit', () => {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing in...';
    btn.disabled = true;
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
