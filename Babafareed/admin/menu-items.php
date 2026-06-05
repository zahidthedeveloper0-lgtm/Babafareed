<?php
// ============================================================
// Baba Fareed Restaurant — Admin Menu Items CRUD
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Menu Items';

$categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();

// ---- Handle POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int)($_POST['item_id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $status = (int)($_POST['status'] ?? 1);
        $errors = [];

        if ($category_id <= 0) {
            $errors[] = 'Please choose a category.';
        }
        if ($name === '') {
            $errors[] = 'Item name is required.';
        }
        if ($price <= 0) {
            $errors[] = 'Please enter a valid price.';
        }

        // Handle image upload
        $img_path = $_POST['existing_image'] ?? '';
        $uploaded = handle_upload('image', 'menu');
        if ($uploaded) {
            $img_path = $uploaded;
        }

        if (empty($errors)) {
            try {
                if ($id) {
                    $pdo->prepare('UPDATE menu_items SET category_id=?,name=?,description=?,price=?,status=?,image_path=? WHERE id=?')
                        ->execute([$category_id, $name, $description, $price, $status, $img_path ?: null, $id]);
                    set_flash('success', 'Menu item updated successfully.');
                } else {
                    $pdo->prepare('INSERT INTO menu_items (category_id,name,description,price,status,image_path) VALUES (?,?,?,?,?,?)')
                        ->execute([$category_id, $name, $description, $price, $status, $img_path ?: null]);
                    set_flash('success', 'New menu item added.');
                }
            } catch (Throwable $e) {
                set_flash('danger', 'Unable to save menu item. ' . $e->getMessage());
            }
        } else {
            set_flash('danger', implode(' ', $errors));
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['item_id'];
        $pdo->prepare('DELETE FROM menu_items WHERE id=?')->execute([$id]);
        set_flash('success', 'Menu item deleted.');
    } elseif ($action === 'toggle') {
        $id = (int)$_POST['item_id'];
        $pdo->prepare('UPDATE menu_items SET status = 1-status WHERE id=?')->execute([$id]);
        set_flash('success', 'Item status toggled.');
    }

    header('Location: ' . SITE_URL . '/admin/menu-items.php');
    exit;
}

// ---- Fetch data ----
$search    = trim($_GET['q'] ?? '');
$cat_filter = (int)($_GET['cat'] ?? 0);
$params = []; $where = [];
if ($search)     { $where[] = 'mi.name LIKE ?'; $params[] = "%$search%"; }
if ($cat_filter) { $where[] = 'mi.category_id = ?'; $params[] = $cat_filter; }
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$items = $pdo->prepare(
    "SELECT mi.*, c.name AS cat_name FROM menu_items mi
     JOIN categories c ON c.id=mi.category_id $where_sql ORDER BY c.sort_order, mi.name"
);
$items->execute($params);
$items = $items->fetchAll();

// Edit item?
$edit_item = null;
if (isset($_GET['edit'])) {
    $es = $pdo->prepare('SELECT * FROM menu_items WHERE id=?');
    $es->execute([(int)$_GET['edit']]);
    $edit_item = $es->fetch();
}

include __DIR__ . '/../includes/header.php';
?>
<style>body{background:var(--gray-100)} main{padding:0}</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Menu Items</h2>
                <p class="text-muted mb-0"><?= count($items) ?> item<?= count($items)!=1?'s':'' ?> shown</p>
            </div>
            <button class="btn btn-gold" data-mdb-toggle="modal" data-mdb-target="#itemModal" onclick="openAdd()">
                <i class="fas fa-plus me-2"></i>Add New Item
            </button>
        </div>
        <?php show_flash(); ?>

        <!-- Filters -->
        <div class="bf-card p-3 mb-4" style="border-radius:var(--radius)">
            <form method="GET" class="row g-2">
                <div class="col-md-5"><input type="text" name="q" class="bf-input" placeholder="Search item name…" value="<?= e($search) ?>"></div>
                <div class="col-md-3">
                    <select name="cat" class="bf-input">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat_filter==$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-gold" type="submit"><i class="fas fa-filter me-1"></i>Filter</button>
                    <a href="<?= SITE_URL ?>/admin/menu-items.php" class="btn btn-gold-outline ms-1">Reset</a>
                </div>
            </form>
        </div>

        <!-- Items Table -->
        <div class="bf-card" style="border-radius:var(--radius);overflow:hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.875rem">
                    <thead style="background:var(--navy);color:#fff">
                        <tr>
                            <th class="ps-4">Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="ps-4">
                            <?php if ($item['image_path']): ?>
                            <img src="<?= UPLOAD_URL . e($item['image_path']) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:8px" alt="">
                            <?php else: ?>
                            <div style="width:48px;height:48px;background:var(--navy);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.5rem">🍽️</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-bold"><?= e($item['name']) ?></div>
                            <small class="text-muted"><?= e(substr($item['description'] ?? '', 0, 50)) ?>…</small>
                        </td>
                        <td><?= e($item['cat_name']) ?></td>
                        <td class="fw-bold" style="color:var(--gold-dark)"><?= fmt_price($item['price']) ?></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="action" value="toggle" class="btn btn-sm <?= $item['status']?'btn-success':'btn-secondary' ?>">
                                    <?= $item['status'] ? 'Active' : 'Hidden' ?>
                                </button>
                            </form>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-gold-outline me-1"
                                onclick='openEdit(<?= json_encode($item) ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirmDelete('Delete <?= addslashes(e($item['name'])) ?>?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">No items found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="itemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--navy);color:#fff">
                <h5 class="modal-title fw-bold" id="modalTitle">Add Menu Item</h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="itemForm">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="item_id" id="item_id" value="">
                <input type="hidden" name="existing_image" id="existing_image" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="bf-label">Item Name *</label>
                            <input type="text" name="name" id="f_name" class="bf-input" required placeholder="e.g. Chicken Tikka">
                        </div>
                        <div class="col-md-4">
                            <label class="bf-label">Price (Rs.) *</label>
                            <input type="number" name="price" id="f_price" class="bf-input" required min="0" step="0.01" placeholder="350">
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Category *</label>
                            <select name="category_id" id="f_cat" class="bf-input" required>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Status</label>
                            <select name="status" id="f_status" class="bf-input">
                                <option value="1">Active (visible)</option>
                                <option value="0">Hidden</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Description</label>
                            <textarea name="description" id="f_desc" class="bf-input" rows="3" placeholder="Short description of the dish…"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="bf-label">Item Image <small class="text-muted">(JPEG/PNG/WebP, max 2MB)</small></label>
                            <input type="file" name="image" class="bf-input" accept="image/jpeg,image/png,image/webp" data-preview="imgPreview">
                            <img id="imgPreview" src="" class="mt-2 d-none rounded" style="max-height:120px;object-fit:cover" alt="Preview">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gold-outline" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold"><i class="fas fa-save me-2"></i>Save Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAdd() {
    const form = document.getElementById('itemForm');
    document.getElementById('modalTitle').textContent = 'Add Menu Item';
    form.reset();
    document.getElementById('item_id').value = '';
    document.getElementById('existing_image').value = '';
    document.getElementById('imgPreview').classList.add('d-none');
    new mdb.Modal(document.getElementById('itemModal')).show();
}
function openEdit(item) {
    document.getElementById('modalTitle').textContent = 'Edit: ' + item.name;
    document.getElementById('item_id').value = item.id;
    document.getElementById('existing_image').value = item.image_path || '';
    document.getElementById('f_name').value = item.name;
    document.getElementById('f_price').value = item.price;
    document.getElementById('f_cat').value = item.category_id;
    document.getElementById('f_status').value = item.status;
    document.getElementById('f_desc').value = item.description || '';
    const preview = document.getElementById('imgPreview');
    if (item.image_path) {
        preview.src = '<?= UPLOAD_URL ?>' + item.image_path;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
    new mdb.Modal(document.getElementById('itemModal')).show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
