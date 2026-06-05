<?php
// ============================================================
// Baba Fareed Restaurant — Register Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) { header('Location: ' . SITE_URL . '/'); exit; }

$page_title = 'Register';
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$pass || !$confirm) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($pass !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check duplicate email
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $error = 'An account with this email already exists. <a href="' . SITE_URL . '/login.php">Login instead</a>.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $ins  = $pdo->prepare('INSERT INTO users (name, email, phone, password, role) VALUES (?,?,?,?,?)');
            $ins->execute([$name, $email, $phone, $hash, 'user']);
            set_flash('success', 'Account created successfully! Please login.');
            header('Location: ' . SITE_URL . '/login.php');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-5" style="background:var(--off-white);min-height:80vh;display:flex;align-items:center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="text-center mb-4">
                    <div style="font-size:3.5rem;margin-bottom:.5rem">🍽️</div>
                    <h1 class="auth-title" style="font-size:1.8rem">Create Account</h1>
                    <p class="text-muted">Join Baba Fareed and start ordering!</p>
                </div>

                <div class="auth-card">
                    <?php if ($error): ?>
                    <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" id="regForm">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="bf-label" for="reg-name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="reg-name" name="name" class="bf-input" required
                                    value="<?= e($_POST['name'] ?? '') ?>" placeholder="Ahmed Khan">
                            </div>
                            <div class="col-12">
                                <label class="bf-label" for="reg-email">Email Address <span class="text-danger">*</span></label>
                                <input type="email" id="reg-email" name="email" class="bf-input" required
                                    value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com">
                            </div>
                            <div class="col-12">
                                <label class="bf-label" for="reg-phone">Phone Number <span class="text-muted">(optional)</span></label>
                                <input type="text" id="reg-phone" name="phone" class="bf-input"
                                    value="<?= e($_POST['phone'] ?? '') ?>" placeholder="03xx xxxxxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="bf-label" for="reg-pass">Password <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" id="reg-pass" name="password" class="bf-input" required
                                        placeholder="Min. 8 characters" minlength="8"
                                        oninput="checkPwdStrength(this.value)">
                                    <button type="button" class="position-absolute end-0 top-50 translate-middle-y border-0 bg-transparent pe-3"
                                        onclick="togglePwd('reg-pass',this)"><i class="fas fa-eye text-muted"></i></button>
                                </div>
                                <div id="pwdStrength" class="mt-1" style="font-size:.78rem"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="bf-label" for="reg-confirm">Confirm Password <span class="text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" id="reg-confirm" name="confirm_password" class="bf-input" required placeholder="Re-enter password">
                                    <button type="button" class="position-absolute end-0 top-50 translate-middle-y border-0 bg-transparent pe-3"
                                        onclick="togglePwd('reg-confirm',this)"><i class="fas fa-eye text-muted"></i></button>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-gold w-100 py-3" id="regBtn">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </button>
                            </div>
                            <div class="col-12 text-center">
                                <span class="text-muted">Already have an account?</span>
                                <a href="<?= SITE_URL ?>/login.php" class="fw-bold ms-1" style="color:var(--navy)">Login</a>
                            </div>
                        </div>
                    </form>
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
function checkPwdStrength(val) {
    const el = document.getElementById('pwdStrength');
    if (!val) { el.innerHTML = ''; return; }
    let strength = 0;
    if (val.length >= 8) strength++;
    if (/[A-Z]/.test(val)) strength++;
    if (/[0-9]/.test(val)) strength++;
    if (/[^A-Za-z0-9]/.test(val)) strength++;
    const labels = ['','<span style="color:#dc3545">Weak</span>','<span style="color:#fd7e14">Fair</span>','<span style="color:#ffc107">Good</span>','<span style="color:#198754">Strong</span>'];
    el.innerHTML = 'Strength: ' + (labels[strength] || '');
}
document.getElementById('regForm').addEventListener('submit', () => {
    const btn = document.getElementById('regBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating account...';
    btn.disabled = true;
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
