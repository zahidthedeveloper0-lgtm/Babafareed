<?php
// ============================================================
// Baba Fareed Restaurant — About Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">Our Story</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">

    <!-- Story Section -->
    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6 reveal">
            <div style="font-size:12rem;text-align:center;filter:drop-shadow(0 20px 40px rgba(0,0,0,.15))">🍖</div>
        </div>
        <div class="col-lg-6 reveal">
            <h2 class="section-title">A Legacy of Flavour</h2>
            <p class="text-muted mt-3 mb-3" style="font-size:1.05rem;line-height:1.85">
                Baba Fareed Restaurant has been serving the authentic flavours of Pakistani cuisine in the heart of North Karachi. Founded with a simple promise — to bring the finest, freshest, and most flavourful food to every table — we have grown into a beloved dining destination for families, friends, and food lovers across the city.
            </p>
            <p class="text-muted mb-4" style="line-height:1.85">
                From our signature <strong style="color:var(--gold-dark)">BBQ platters</strong> char-grilled to perfection, to our rich and aromatic <strong style="color:var(--gold-dark)">Karahi</strong> cooked in traditional woks, every dish is a celebration of Pakistan's rich culinary heritage. We source only the freshest ingredients and prepare every meal with the love and care of a home kitchen.
            </p>
            <div class="d-flex gap-3 flex-wrap">
                <div class="text-center p-3" style="background:#fff;border-radius:12px;box-shadow:var(--shadow-sm);min-width:100px">
                    <div style="font-size:2rem;font-weight:800;color:var(--gold-dark);font-family:'Playfair Display',serif">8+</div>
                    <small class="text-muted">Categories</small>
                </div>
                <div class="text-center p-3" style="background:#fff;border-radius:12px;box-shadow:var(--shadow-sm);min-width:100px">
                    <div style="font-size:2rem;font-weight:800;color:var(--gold-dark);font-family:'Playfair Display',serif">30+</div>
                    <small class="text-muted">Menu Items</small>
                </div>
                <div class="text-center p-3" style="background:#fff;border-radius:12px;box-shadow:var(--shadow-sm);min-width:100px">
                    <div style="font-size:2rem;font-weight:800;color:var(--gold-dark);font-family:'Playfair Display',serif">7 hrs</div>
                    <small class="text-muted">Daily Service</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Values -->
    <div class="py-5 bg-white rounded-4 px-4 mb-5 reveal">
        <h2 class="section-title text-center mb-2">Our Values</h2>
        <p class="text-center text-muted mb-5">The principles that guide every dish we serve</p>
        <div class="row g-4 stagger">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div style="font-size:3.5rem;margin-bottom:1rem">🌿</div>
                    <h5 style="color:var(--navy);font-weight:700">Fresh Ingredients</h5>
                    <p class="text-muted">We source only the freshest locally-grown produce and highest-quality meats for every dish.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div style="font-size:3.5rem;margin-bottom:1rem">❤️</div>
                    <h5 style="color:var(--navy);font-weight:700">Made with Love</h5>
                    <p class="text-muted">Every recipe is crafted with passion, patience, and the traditional methods passed down through generations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div style="font-size:3.5rem;margin-bottom:1rem">⭐</div>
                    <h5 style="color:var(--navy);font-weight:700">Quality First</h5>
                    <p class="text-muted">We never compromise on quality. From the first bite to the last, every mouthful should be extraordinary.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Location Info -->
    <div class="row g-4 align-items-center reveal">
        <div class="col-lg-6">
            <h2 class="section-title">Visit Us</h2>
            <p class="text-muted mt-3 mb-4">Come dine with us and experience the warmth of Baba Fareed's hospitality. We're open every evening — perfect for family dinners, gatherings, and late-night cravings.</p>
            <ul class="list-unstyled">
                <li class="mb-3 d-flex gap-3 align-items-start">
                    <i class="fas fa-map-marker-alt text-gold mt-1" style="font-size:1.2rem;width:20px"></i>
                    <span><?= RESTAURANT_ADDRESS ?></span>
                </li>
                <li class="mb-3 d-flex gap-3 align-items-center">
                    <i class="fas fa-phone text-gold" style="font-size:1.2rem;width:20px"></i>
                    <a href="tel:03133377848" class="text-dark text-decoration-none fw-bold"><?= RESTAURANT_PHONE ?></a>
                </li>
                <li class="mb-3 d-flex gap-3 align-items-center">
                    <i class="fas fa-clock text-gold" style="font-size:1.2rem;width:20px"></i>
                    <span><strong><?= OPENING_HOURS ?></strong></span>
                </li>
            </ul>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-gold mt-2">
                <i class="fas fa-envelope me-2"></i>Send Us a Message
            </a>
        </div>
        <div class="col-lg-6">
            <div class="rounded-4 overflow-hidden shadow" style="height:300px;background:linear-gradient(135deg,var(--navy-dark),var(--navy));display:flex;align-items:center;justify-content:center;font-size:8rem">
                🗺️
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
