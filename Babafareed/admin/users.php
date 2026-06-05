<?php
// ============================================================
// Baba Fareed Restaurant — Admin User Management
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Manage Users';

// Handle role update / toggle active
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $uid = (int)($_POST['user_id'] ?? 0);
    if ($uid === current_user_id()) {
        set_flash('warning', 'You cannot modify your own account here.');
    } elseif (isset($_POST['update_role'])) {
        $role = $_POST['role'];
        if (in_array($role, ['user','developer','admin'])) {
            $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$role, $uid]);
            set_flash('success', 'User role updated.');
        }
    } elseif (isset($_POST['toggle_active'])) {
        $pdo->prepare('UPDATE users SET is_active = 1 - is_active WHERE id=?')->execute([$uid]);
        set_flash('success', 'User status toggled.');
    }
    header('Location: ' . SITE_URL . '/admin/users.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
$params = [];
$where  = '';
if ($search) { $where = "WHERE name LIKE ? OR email LIKE ?"; $params = ["%$search%","%$search%"]; }

$users = $pdo->prepare("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id=u.id) AS order_count FROM users u $where ORDER BY u.created_at DESC");
$users->execute($params);
$users = $users->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<style>body{background:var(--gray-100)} main{padding:0}</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Users</h2>
                <p class="text-muted mb-0"><?= count($users) ?> user<?= count($users)!=1?'s':'' ?></p>
            </div>
        </div>
        <?php show_flash(); ?>

        <!-- Search -->
        <div class="bf-card p-3 mb-4" style="border-radius:var(--radius)">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="bf-input flex-grow-1" placeholder="Search by name or email…" value="<?= e($search) ?>">
                <button class="btn btn-gold" type="submit"><i class="fas fa-search me-1"></i>Search</button>
                <?php if ($search): ?><a href="<?= SITE_URL ?>/admin/users.php" class="btn btn-gold-outline">Reset</a><?php endif; ?>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bf-card" style="border-radius:var(--radius);overflow:hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.875rem">
                    <thead style="background:var(--navy);color:#fff">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Orders</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="ps-4"><?= $u['id'] ?></td>
                        <td class="fw-bold"><?= e($u['name']) ?></td>
                        <td class="text-muted"><?= e($u['email']) ?></td>
                        <td><?= e($u['phone'] ?? '—') ?></td>
                        <td><span class="badge bg-navy"><?= $u['order_count'] ?></span></td>
                        <td>
                            <?php if ($u['id'] !== current_user_id()): ?>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <select name="role" class="bf-input d-inline" style="padding:.25rem .5rem;font-size:.8rem;width:auto"
                                    onchange="this.form.querySelector('[name=update_role]').click()">
                                    <option value="user"      <?= $u['role']==='user'?'selected':''      ?>>User</option>
                                    <option value="developer" <?= $u['role']==='developer'?'selected':'' ?>>Developer</option>
                                    <option value="admin"     <?= $u['role']==='admin'?'selected':''     ?>>Admin</option>
                                </select>
                                <button type="submit" name="update_role" class="d-none"></button>
                            </form>
                            <?php else: ?>
                            <span class="badge" style="background:var(--gold);color:var(--navy-dark)">You (Admin)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['is_active']): ?>
                            <span class="badge bg-success">Active</span>
                            <?php else: ?>
                            <span class="badge bg-danger">Banned</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if ($u['id'] !== current_user_id()): ?>
                            <form method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <button type="submit" name="toggle_active"
                                    class="btn btn-sm <?= $u['is_active']?'btn-outline-danger':'btn-outline-success' ?>"
                                    onclick="return confirm('<?= $u['is_active']?'Ban':'Unban' ?> this user?')">
                                    <?= $u['is_active'] ? '🚫 Ban' : '✅ Unban' ?>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-5">No users found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
