<?php
// ============================================================
// Baba Fareed Restaurant — Home Page (index.php)
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Home';

// Fetch data
$announcement = get_setting($pdo, 'announcement');
$hero_title   = get_setting($pdo, 'hero_title', 'Authentic Flavors of Karachi');
$hero_sub     = get_setting($pdo, 'hero_subtitle', 'Experience the true taste of Pakistani cuisine.');

$deals = $pdo->query('SELECT * FROM deals WHERE is_active=1 ORDER BY id DESC')->fetchAll();
$categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();

$popular = $pdo->query(
    'SELECT mi.*, c.name AS cat_name FROM menu_items mi
     JOIN categories c ON c.id = mi.category_id
     WHERE mi.status=1 ORDER BY RAND() LIMIT 8'
)->fetchAll();

$stats = [
    'items'  => $pdo->query('SELECT COUNT(*) FROM menu_items WHERE status=1')->fetchColumn(),
    'cats'   => $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'orders' => $pdo->query('SELECT COUNT(*) FROM orders WHERE status="delivered"')->fetchColumn(),
];

require_once __DIR__ . '/includes/header.php';
?>
<meta name="site-url" content="<?= SITE_URL ?>">

<!-- ===================== HERO ===================== -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-8 col-xl-7 hero-content">
                <span class="hero-tag"><i class="fas fa-clock me-2"></i>Open <?= OPENING_HOURS ?> Daily</span>
                <h1 class="hero-title">
                    <?= e($hero_title) ?><br>
                    <span class="gold-text">Since Forever.</span>
                </h1>
                <p class="hero-subtitle"><?= e($hero_sub) ?></p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold btn-lg">
                        <i class="fas fa-utensils me-2"></i>View Menu
                    </a>
                    <a href="<?= SITE_URL ?>/menu.php#deals" class="btn btn-hero-outline btn-lg">
                        <i class="fas fa-tag me-2"></i>Today's Deals
                    </a>
                </div>
                <div class="hero-stats stagger">
                    <div class="hero-stat">
                        <span class="stat-num" data-counter data-target="<?= $stats['items'] ?>" data-suffix="+"><?= $stats['items'] ?>+</span>
                        <span class="stat-label">Menu Items</span>
                    </div>
                    <div class="hero-stat">
                        <span class="stat-num" data-counter data-target="<?= $stats['cats'] ?>"><?= $stats['cats'] ?></span>
                        <span class="stat-label">Categories</span>
                    </div>
                    <div class="hero-stat">
                        <span class="stat-num" data-counter data-target="<?= max(500, $stats['orders']) ?>" data-suffix="+"><?= max(500, $stats['orders']) ?>+</span>
                        <span class="stat-label">Happy Orders</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== INFO STRIP ===================== -->
<section class="info-strip">
    <div class="container">
        <div class="row g-4 stagger">
            <div class="col-md-3 col-6">
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-title">Our Location</div>
                    <div class="info-text">North Karachi, Sector 5-B-2</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-title">Opening Hours</div>
                    <div class="info-text"><?= OPENING_HOURS ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-title">Call Us</div>
                    <div class="info-text"><?= RESTAURANT_PHONE ?></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-item">
                    <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
                    <div class="info-title">WhatsApp</div>
                    <div class="info-text"><a href="https://wa.me/923133377848" class="text-white">Chat with Us</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FEATURED DEALS ===================== -->
<?php if (!empty($deals)): ?>
<section class="py-5 deals-slider-section" id="deals">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title text-center">🎯 Today's Special Deals</h2>
            <p class="section-subtitle">Handpicked combos at unbeatable prices</p>
        </div>
        <div class="home-slider home-deals-slider">
            <button type="button" class="carousel-btn prev" aria-label="Previous deals" onclick="scrollCarousel(-1, this)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="home-slider-track">
                <?php foreach ($deals as $deal): ?>
                <div class="home-slider-slide">
                    <div class="deal-card h-100">
                        <?php if ($deal['image_path']): ?>
                        <img src="<?= UPLOAD_URL . e($deal['image_path']) ?>" class="deal-card-img rounded mb-3 w-100" alt="<?= e($deal['name']) ?>">
                        <?php endif; ?>
                        <div class="deal-name mb-1"><?= e($deal['name']) ?></div>
                        <div class="deal-price mb-2"><?= fmt_price($deal['price']) ?></div>
                        <div class="deal-details mb-3"><?= e($deal['details']) ?></div>
                        <button type="button" class="btn btn-gold btn-sm w-100"
                            onclick="addToCart(this, 'deal-<?= $deal['id'] ?>', '<?= addslashes(e($deal['name'])) ?>', <?= $deal['price'] ?>)">
                            <i class="fas fa-cart-plus me-1"></i>Add to Cart
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="carousel-btn next" aria-label="Next deals" onclick="scrollCarousel(1, this)">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===================== CATEGORIES ===================== -->
<section class="py-5 category-slider-section">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title text-center">Browse by Category</h2>
            <p class="section-subtitle">From sizzling BBQ to creamy Karahi — we have it all</p>
        </div>
        <!-- Category slider (homepage only) -->
        <div class="home-slider home-category-slider">
            <button type="button" class="carousel-btn prev" aria-label="Previous categories" onclick="scrollCarousel(-1, this)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="home-slider-track" id="homeCategorySlider">
                <?php foreach ($categories as $cat): ?>
                <a href="<?= SITE_URL ?>/menu.php?cat=<?= e($cat['slug']) ?>" class="category-card-carousel home-slider-slide">
                    <span class="cat-icon"><?= $cat['icon'] ?></span>
                    <span class="cat-name"><?= e($cat['name']) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
            <button type="button" class="carousel-btn next" aria-label="Next categories" onclick="scrollCarousel(1, this)">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- ===================== POPULAR ITEMS ===================== -->
<section class="py-5 popular-slider-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5 reveal flex-wrap gap-3">
            <div>
                <h2 class="section-title">Popular Items</h2>
                <p class="section-subtitle mb-0">Customer favourites from our kitchen</p>
            </div>
            <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold-outline d-none d-md-inline-flex">
                View Full Menu <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        <div class="home-slider home-popular-slider">
            <button type="button" class="carousel-btn prev" aria-label="Previous popular items" onclick="scrollCarousel(-1, this)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="home-slider-track">
                <?php foreach ($popular as $item): ?>
                <div class="home-slider-slide">
                    <div class="bf-card h-100 popular-slider-card">
                        <?php if ($item['image_path']): ?>
                        <img src="<?= UPLOAD_URL . e($item['image_path']) ?>" class="card-img-top" alt="<?= e($item['name']) ?>">
                        <?php else: ?>
                        <div class="item-emoji">
                            <?php
                            $emojis = ['Fast Food'=>'🍔','BBQ'=>'🔥','Chinese Food'=>'🥡','Handi'=>'🫕','Karahi'=>'🍲','Sweet Dish'=>'🍮','Tea'=>'🫖','Deals'=>'🎯'];
                            echo $emojis[$item['cat_name']] ?? '🍽️';
                            ?>
                        </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-navy mb-2 align-self-start"><?= e($item['cat_name']) ?></span>
                            <h6 class="card-title"><?= e($item['name']) ?></h6>
                            <p class="card-text flex-grow-1"><?= e(substr($item['description'] ?? '', 0, 70)) ?><?= strlen($item['description'] ?? '') > 70 ? '…' : '' ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="price-tag"><?= fmt_price($item['price']) ?></span>
                                <button type="button" class="btn-add-cart"
                                    onclick="addToCart(this, <?= $item['id'] ?>, '<?= addslashes(e($item['name'])) ?>', <?= $item['price'] ?>)">
                                    <i class="fas fa-plus me-1"></i>Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="carousel-btn next" aria-label="Next popular items" onclick="scrollCarousel(1, this)">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="text-center mt-4 d-md-none">
            <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold">View Full Menu</a>
        </div>
    </div>
</section>

<!-- ===================== OUR AMBIANCE ===================== -->
<section class="py-5 bg-white ambiance-section">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <h2 class="section-title text-center">Our Ambiance</h2>
            <p class="section-subtitle">What makes dining at Baba Fareed special</p>
        </div>
        <?php
        $ambiance_features = [
            ['icon' => 'fa-certificate', 'title' => '100% Halal',           'desc' => 'Every dish prepared with certified halal ingredients you can trust.'],
            ['icon' => 'fa-tree',        'title' => 'Open Air Seating',     'desc' => 'Enjoy your meal in a relaxed outdoor setting with fresh air.'],
            ['icon' => 'fa-snowflake',   'title' => 'AC Hall for Families', 'desc' => 'Comfortable, air-conditioned dining space perfect for family gatherings.'],
            ['icon' => 'fa-leaf',        'title' => 'Fresh Ingredients',    'desc' => 'We use fresh, quality ingredients in every order from our kitchen.'],
        ];
        ?>
        <div class="home-slider home-ambiance-slider">
            <button type="button" class="carousel-btn prev" aria-label="Previous feature" onclick="scrollCarousel(-1, this)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="home-slider-track">
                <?php foreach ($ambiance_features as $feature): ?>
                <div class="home-slider-slide">
                    <div class="ambiance-card">
                        <div class="ambiance-icon">
                            <i class="fas <?= e($feature['icon']) ?>"></i>
                        </div>
                        <h3 class="ambiance-title"><?= e($feature['title']) ?></h3>
                        <p class="ambiance-desc"><?= e($feature['desc']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="carousel-btn next" aria-label="Next feature" onclick="scrollCarousel(1, this)">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- ===================== MAP + CTA ===================== -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <h2 class="section-title">Find Us Here</h2>
                <p class="text-muted mb-3">Main 2 Minute Chowrangi, Near MYM Hospital,<br>Sector 5-B-2 North Karachi Twp, Karachi</p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2"><i class="fas fa-clock text-gold me-2"></i><strong>Hours:</strong> <?= OPENING_HOURS ?></li>
                    <li class="mb-2"><i class="fas fa-phone text-gold me-2"></i><strong>Phone:</strong> <a href="tel:03133377848"><?= RESTAURANT_PHONE ?></a></li>
                    <li><i class="fab fa-whatsapp text-gold me-2"></i><strong>WhatsApp:</strong> <a href="https://wa.me/923133377848" target="_blank">Send Message</a></li>
                </ul>
                <a href="https://maps.google.com/?q=Main+2+Minute+Chowrangi+Near+MYM+Hospital+North+Karachi" target="_blank" class="btn btn-gold">
                    <i class="fas fa-map-marker-alt me-2"></i>Open in Google Maps
                </a>
            </div>
            <div class="col-lg-6 reveal">
                <div class="rounded-4 overflow-hidden shadow" style="height:350px">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3618.3!2d67.0!3d24.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDU0JzAwLjAiTiA2N8KwMDAnMDAuMCJF!5e0!3m2!1sen!2spk!4v1620000000000!5m2!1sen!2spk"
                        width="100%" height="350" style="border:0" allowfullscreen loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="Baba Fareed Restaurant Location">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== BOTTOM CTA ===================== -->
<section class="py-5" style="background:linear-gradient(135deg,#8E0000,#E53935)">
    <div class="container text-center text-white reveal">
        <h2 class="mb-3" style="font-family:'Playfair Display',serif;font-size:2.2rem;">Hungry? Order Now! 🍽️</h2>
        <p class="mb-4 opacity-75">Browse our full menu and get your favourite dish delivered fresh.</p>
        <a href="<?= SITE_URL ?>/menu.php" class="btn btn-gold btn-lg me-3">
            <i class="fas fa-utensils me-2"></i>Order Online
        </a>
        <a href="https://wa.me/923133377848" class="btn btn-gold-outline btn-lg" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>WhatsApp Order
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
