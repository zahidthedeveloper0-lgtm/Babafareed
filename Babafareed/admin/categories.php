<?php
// ============================================================
// Baba Fareed Restaurant — Admin Categories CRUD
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id   = (int)($_POST['cat_id'] ?? 0);
        $name = trim($_POST['name']);
        $icon = trim($_POST['icon']);
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

        if ($id) {
            $pdo->prepare('UPDATE categories SET name=?,slug=?,icon=? WHERE id=?')
                ->execute([$name, $slug, $icon, $id]);
            set_flash('success', 'Category updated.');
        } else {
            // Check unique slug
            $exists = $pdo->prepare('SELECT id FROM categories WHERE slug=?');
            $exists->execute([$slug]);
            if ($exists->fetch()) {
                set_flash('warning', 'A category with that name already exists.');
            } else {
                $sort = (int)$pdo->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM categories')->fetchColumn();
                $pdo->prepare('INSERT INTO categories (name,slug,icon,sort_order) VALUES (?,?,?,?)')
                    ->execute([$name, $slug, $icon, $sort]);
                set_flash('success', 'Category added.');
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['cat_id'];
        // Check if any items use this category
        $count = $pdo->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id=?');
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            set_flash('warning', 'Cannot delete: this category has menu items linked to it. Remove or re-assign them first.');
        } else {
            $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);
            set_flash('success', 'Category deleted.');
        }
    }

    header('Location: ' . SITE_URL . '/admin/categories.php');
    exit;
}

$cats = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM menu_items mi WHERE mi.category_id=c.id) AS item_count
     FROM categories c ORDER BY c.sort_order'
)->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<style>body{background:var(--gray-100)} main{padding:0}</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Categories</h2>
                <p class="text-muted mb-0"><?= count($cats) ?> categories</p>
            </div>
            <button class="btn btn-gold" data-mdb-toggle="modal" data-mdb-target="#catModal" onclick="openAdd()">
                <i class="fas fa-plus me-2"></i>Add Category
            </button>
        </div>
        <?php show_flash(); ?>

        <div class="bf-card" style="border-radius:var(--radius);overflow:hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:var(--navy);color:#fff">
                        <tr>
                            <th class="ps-4">Icon</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Items</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($cats as $cat): ?>
                    <tr>
                        <td class="ps-4" style="font-size:1.75rem"><?= $cat['icon'] ?></td>
                        <td class="fw-bold" style="color:var(--navy)"><?= e($cat['name']) ?></td>
                        <td><code><?= e($cat['slug']) ?></code></td>
                        <td><span class="badge bg-navy"><?= $cat['item_count'] ?> items</span></td>
                        <td>
                            <button class="btn btn-sm btn-gold-outline me-1"
                                onclick='openEdit(<?= json_encode($cat) ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirmDelete('Delete category: <?= addslashes(e($cat['name'])) ?>?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="catModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--navy);color:#fff">
                <h5 class="modal-title fw-bold" id="catModalTitle">Add Category</h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="cat_id" id="cat_id" value="">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="bf-label">Category Name *</label>
                        <input type="text" name="name" id="cat_name" class="bf-input" required placeholder="e.g. BBQ">
                        <small class="text-muted">Slug will be auto-generated from name.</small>
                    </div>
                    <div class="mb-3">
                        <label class="bf-label">Icon (Emoji)</label>
                        <input type="text" name="icon" id="cat_icon" class="bf-input" placeholder="🔥" maxlength="10">
                        <small class="text-muted">Paste a single emoji character</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gold-outline" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold"><i class="fas fa-save me-2"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAdd() {
    document.getElementById('catModalTitle').textContent = 'Add Category';
    document.getElementById('cat_id').value = '';
    document.getElementById('cat_name').value = '';
    document.getElementById('cat_icon').value = '';
    new mdb.Modal(document.getElementById('catModal')).show();
}
function openEdit(cat) {
    document.getElementById('catModalTitle').textContent = 'Edit: ' + cat.name;
    document.getElementById('cat_id').value = cat.id;
    document.getElementById('cat_name').value = cat.name;
    document.getElementById('cat_icon').value = cat.icon;
    new mdb.Modal(document.getElementById('catModal')).show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
