<?php
// ============================================================
// Baba Fareed Restaurant — Admin Deals CRUD
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Deals';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id      = (int)($_POST['deal_id'] ?? 0);
        $name    = trim($_POST['name']);
        $price   = (float)$_POST['price'];
        $details = trim($_POST['details'] ?? '');
        $active  = (int)($_POST['is_active'] ?? 1);

        $img_path = $_POST['existing_image'] ?? null;
        $uploaded = handle_upload('image', 'gallery');
        if ($uploaded) $img_path = $uploaded;

        if ($id) {
            $pdo->prepare('UPDATE deals SET name=?,price=?,details=?,is_active=?,image_path=? WHERE id=?')
                ->execute([$name, $price, $details, $active, $img_path, $id]);
            set_flash('success', 'Deal updated.');
        } else {
            $pdo->prepare('INSERT INTO deals (name,price,details,is_active,image_path) VALUES (?,?,?,?,?)')
                ->execute([$name, $price, $details, $active, $img_path]);
            set_flash('success', 'New deal added.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['deal_id'];
        $pdo->prepare('DELETE FROM deals WHERE id=?')->execute([$id]);
        set_flash('success', 'Deal deleted.');
    } elseif ($action === 'toggle') {
        $id = (int)$_POST['deal_id'];
        $pdo->prepare('UPDATE deals SET is_active = 1-is_active WHERE id=?')->execute([$id]);
        set_flash('success', 'Deal status toggled.');
    }

    header('Location: ' . SITE_URL . '/admin/deals.php');
    exit;
}

$deals = $pdo->query('SELECT * FROM deals ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<style>body{background:var(--gray-100)} main{padding:0}</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Deals & Combos</h2>
                <p class="text-muted mb-0"><?= count($deals) ?> deal<?= count($deals)!=1?'s':'' ?></p>
            </div>
            <button class="btn btn-gold" data-mdb-toggle="modal" data-mdb-target="#dealModal" onclick="openAdd()">
                <i class="fas fa-plus me-2"></i>Add Deal
            </button>
        </div>
        <?php show_flash(); ?>

        <div class="row g-4">
            <?php foreach ($deals as $deal): ?>
            <div class="col-lg-4 col-md-6">
                <div class="bf-card h-100">
                    <?php if ($deal['image_path']): ?>
                    <img src="<?= UPLOAD_URL . e($deal['image_path']) ?>" class="card-img-top" style="height:180px;object-fit:cover" alt="<?= e($deal['name']) ?>">
                    <?php else: ?>
                    <div style="height:120px;background:linear-gradient(135deg,var(--navy-dark),var(--navy));display:flex;align-items:center;justify-content:center;font-size:3.5rem">🎯</div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0"><?= e($deal['name']) ?></h5>
                            <?php if ($deal['is_active']): ?>
                            <span class="badge bg-success">Active</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">Hidden</span>
                            <?php endif; ?>
                        </div>
                        <div class="price-tag mb-2"><?= fmt_price($deal['price']) ?></div>
                        <p class="card-text text-muted" style="font-size:.85rem"><?= e($deal['details']) ?></p>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-gold-outline btn-sm flex-grow-1"
                                onclick='openEdit(<?= json_encode($deal) ?>)'>
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="deal_id" value="<?= $deal['id'] ?>">
                                <button type="submit" name="action" value="toggle" class="btn btn-sm <?= $deal['is_active']?'btn-outline-warning':'btn-outline-success' ?>">
                                    <?= $deal['is_active'] ? '🙈 Hide' : '👁 Show' ?>
                                </button>
                            </form>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="deal_id" value="<?= $deal['id'] ?>">
                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirmDelete('Delete deal: <?= addslashes(e($deal['name'])) ?>?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($deals)): ?>
            <div class="col-12 text-center py-5 text-muted">
                <div style="font-size:4rem">🎯</div>
                <p class="mt-2">No deals yet. Add your first combo!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="dealModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:var(--navy);color:#fff">
                <h5 class="modal-title fw-bold" id="dealModalTitle">Add Deal</h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="dealForm">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="deal_id" id="deal_id" value="">
                <input type="hidden" name="existing_image" id="deal_existing_img" value="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="bf-label">Deal Name *</label>
                            <input type="text" name="name" id="d_name" class="bf-input" required placeholder="e.g. Family BBQ Deal">
                        </div>
                        <div class="col-md-4">
                            <label class="bf-label">Price (Rs.) *</label>
                            <input type="number" name="price" id="d_price" class="bf-input" required min="0" step="0.01" placeholder="1499">
                        </div>
                        <div class="col-12">
                            <label class="bf-label">What's Included</label>
                            <textarea name="details" id="d_details" class="bf-input" rows="3" placeholder="4 Seekh Kabab + 4 Chicken Tikka + 4 Naan + 1.5L Drink…"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Status</label>
                            <select name="is_active" id="d_active" class="bf-input">
                                <option value="1">Active (shown on homepage)</option>
                                <option value="0">Hidden</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="bf-label">Banner Image <small class="text-muted">(JPEG/PNG/WebP, max 2MB)</small></label>
                            <input type="file" name="image" class="bf-input" accept="image/jpeg,image/png,image/webp" data-preview="dealImgPreview">
                        </div>
                        <div class="col-12">
                            <img id="dealImgPreview" src="" class="d-none rounded" style="max-height:120px;object-fit:cover" alt="Preview">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gold-outline" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold"><i class="fas fa-save me-2"></i>Save Deal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAdd() {
    document.getElementById('dealModalTitle').textContent = 'Add New Deal';
    document.getElementById('deal_id').value = '';
    document.getElementById('deal_existing_img').value = '';
    document.getElementById('dealForm').reset();
    document.getElementById('dealImgPreview').classList.add('d-none');
    new mdb.Modal(document.getElementById('dealModal')).show();
}
function openEdit(deal) {
    document.getElementById('dealModalTitle').textContent = 'Edit: ' + deal.name;
    document.getElementById('deal_id').value = deal.id;
    document.getElementById('deal_existing_img').value = deal.image_path || '';
    document.getElementById('d_name').value = deal.name;
    document.getElementById('d_price').value = deal.price;
    document.getElementById('d_details').value = deal.details || '';
    document.getElementById('d_active').value = deal.is_active;
    const preview = document.getElementById('dealImgPreview');
    if (deal.image_path) {
        preview.src = '<?= UPLOAD_URL ?>' + deal.image_path;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
    new mdb.Modal(document.getElementById('dealModal')).show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
