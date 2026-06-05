<?php
// ============================================================
// Baba Fareed Restaurant — Menu Page
// ============================================================
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Menu';

// Fetch all categories
$categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();

// Fetch all active menu items with category info
$menu_items = $pdo->query(
    'SELECT mi.*, c.name AS cat_name, c.slug AS cat_slug, c.icon AS cat_icon, "menu_item" AS item_type
     FROM menu_items mi JOIN categories c ON c.id = mi.category_id
     WHERE mi.status = 1 ORDER BY c.sort_order, mi.name'
)->fetchAll();

// Fetch all active deals
$deals = $pdo->query(
    'SELECT id, name, price, details AS description, image_path, "deals" AS cat_slug, "🎯" AS cat_icon, "Deals" AS cat_name, "deal" AS item_type
     FROM deals
     WHERE is_active = 1 ORDER BY name'
)->fetchAll();

// Merge deals with menu items for combined display
$all_items = array_merge($menu_items, $deals);

// Active filter from GET
$active_cat = trim($_GET['cat'] ?? 'all');

require_once __DIR__ . '/includes/header.php';
?>
<meta name="site-url" content="<?= SITE_URL ?>">

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative" style="z-index:2">
        <h1 class="page-title">Our Menu</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Home</a></li>
                <li class="breadcrumb-item active">Menu</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">

    <!-- Search Bar -->
    <div class="row justify-content-center mb-4">
        <div class="col-lg-6">
            <div class="input-group">
                <span class="input-group-text" style="background:var(--navy);border-color:var(--navy);color:var(--gold)">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" id="menuSearch" class="form-control bf-input"
                    placeholder="Search menu items..." autocomplete="off"
                    style="border-left:none;border-color:var(--gray-200)">
            </div>
        </div>
    </div>

    <!-- Category Filter Tabs -->
    <div class="filter-tabs justify-content-center mb-4">
        <button class="filter-tab <?= $active_cat === 'all' ? 'active' : '' ?>" data-cat="all">
            🍽️ All Items
        </button>
        <?php foreach ($categories as $cat): ?>
        <button class="filter-tab <?= $active_cat === $cat['slug'] ? 'active' : '' ?>" data-cat="<?= e($cat['slug']) ?>">
            <?= $cat['icon'] ?> <?= e($cat['name']) ?>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Menu Grid -->
    <div class="row g-4" id="menuGrid">
        <?php foreach ($all_items as $item): ?>
        <div class="col-xl-3 col-lg-4 col-md-6 menu-col">
            <div class="bf-card h-100 menu-item-card"
                data-category="<?= e($item['cat_slug']) ?>"
                data-name="<?= e(strtolower($item['name'])) ?>"
                data-desc="<?= e(strtolower($item['description'] ?? '')) ?>"
                data-item-type="<?= e($item['item_type'] ?? 'menu_item') ?>">

                <?php if ($item['image_path']): ?>
                <img src="<?= UPLOAD_URL . e($item['image_path']) ?>" class="card-img-top" alt="<?= e($item['name']) ?>" loading="lazy">
                <?php else: ?>
                <div class="item-emoji"><?= $item['cat_icon'] ?></div>
                <?php endif; ?>

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-navy mb-2 align-self-start" style="font-size:.7rem"><?= e($item['cat_name']) ?></span>
                    <h6 class="card-title"><?= e($item['name']) ?></h6>
                    <?php if ($item['description']): ?>
                    <p class="card-text flex-grow-1"><?= e(substr($item['description'], 0, 80)) ?><?= strlen($item['description']) > 80 ? '…' : '' ?></p>
                    <?php else: ?>
                    <div class="flex-grow-1"></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="price-tag"><?= fmt_price($item['price']) ?></span>
                        <button class="btn-add-cart"
                            onclick="addToCart(this, <?= $item['id'] ?>, '<?= addslashes(e($item['name'])) ?>', <?= $item['price'] ?>)">
                            <i class="fas fa-cart-plus me-1"></i>Add
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- No results -->
    <div id="noResults" class="text-center py-5 d-none">
        <div style="font-size:4rem">🔍</div>
        <h4 class="text-muted mt-3">No items found</h4>
        <p class="text-muted">Try a different search term or category</p>
        <button class="btn btn-gold" onclick="document.getElementById('menuSearch').value=''; document.querySelector('.filter-tab[data-cat=all]').click()">
            Show All Items
        </button>
    </div>
</div>

<script>
// Pre-select category from URL parameter
document.addEventListener('DOMContentLoaded', () => {
    const cat = '<?= e($active_cat) ?>';
    if (cat && cat !== 'all') {
        const tab = document.querySelector('.filter-tab[data-cat="' + cat + '"]');
        if (tab) tab.click();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
