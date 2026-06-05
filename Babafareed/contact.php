<?php
// ============================================================
// Baba Fareed Restaurant — Contact Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Us';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, message) VALUES (?,?,?,?)');
        $stmt->execute([$name, $email, $phone, $message]);
        $success = 'Thank you! Your message has been sent. We\'ll get back to you shortly.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">

        <!-- Contact Info -->
        <div class="col-lg-5 reveal">
            <h2 class="section-title">Get in Touch</h2>
            <p class="text-muted mt-3 mb-4">Have a question, feedback, or want to place a bulk order? We'd love to hear from you!</p>

            <div class="d-flex flex-column gap-4">
                <div class="d-flex gap-3 align-items-start">
                    <div style="width:50px;height:50px;background:var(--navy);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-map-marker-alt text-gold fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold mb-1" style="color:var(--navy)">Our Location</div>
                        <div class="text-muted"><?= RESTAURANT_ADDRESS ?></div>
                    </div>
                </div>
                <div class="d-flex gap-3 align-items-start">
                    <div style="width:50px;height:50px;background:var(--navy);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-phone text-gold fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold mb-1" style="color:var(--navy)">Phone</div>
                        <a href="tel:03133377848" class="text-muted text-decoration-none"><?= RESTAURANT_PHONE ?></a>
                    </div>
                </div>
                <div class="d-flex gap-3 align-items-start">
                    <div style="width:50px;height:50px;background:#25d366;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fab fa-whatsapp text-white fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold mb-1" style="color:var(--navy)">WhatsApp</div>
                        <a href="https://wa.me/923133377848" class="text-muted text-decoration-none" target="_blank">Chat with us instantly</a>
                    </div>
                </div>
                <div class="d-flex gap-3 align-items-start">
                    <div style="width:50px;height:50px;background:var(--gold);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-clock text-white fa-lg"></i>
                    </div>
                    <div>
                        <div class="fw-bold mb-1" style="color:var(--navy)">Opening Hours</div>
                        <div class="text-muted"><?= OPENING_HOURS ?> — Daily</div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="mt-4 rounded-4 overflow-hidden shadow">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3618.3!2d67.0!3d24.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDU0JzAwLjAiTiA2N8KwMDAnMDAuMCJF!5e0!3m2!1sen!2spk!4v1620000000000!5m2!1sen!2spk"
                    width="100%" height="250" style="border:0;display:block" allowfullscreen loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" title="Restaurant Location">
                </iframe>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7 reveal">
            <div class="auth-card">
                <h3 class="auth-title mb-1">Send a Message</h3>
                <p class="text-muted mb-4">We usually respond within a few hours.</p>

                <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= e($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="bf-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="bf-input" required
                                value="<?= e($_POST['name'] ?? '') ?>" placeholder="Ahmed Khan">
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="bf-input" required
                                value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com">
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Phone Number <span class="text-muted">(optional)</span></label>
                            <input type="text" name="phone" class="bf-input"
                                value="<?= e($_POST['phone'] ?? '') ?>" placeholder="03xx xxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Your Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="bf-input" rows="5" required
                                placeholder="Write your message here..."><?= e($_POST['message'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-gold w-100 py-3">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
