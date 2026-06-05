<?php
// ============================================================
// Baba Fareed Restaurant — Admin Site Settings
// ============================================================
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_role('developer');
$page_title = 'Site Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('UPDATE settings SET setting_val=? WHERE setting_key=?');
    foreach ($_POST['settings'] as $key => $val) {
        // Sanitize key (alphanumeric + underscore only)
        $key = preg_replace('/[^a-z0-9_]/', '', $key);
        $stmt->execute([trim($val), $key]);
    }
    set_flash('success', 'Settings saved successfully!');
    header('Location: ' . SITE_URL . '/admin/settings.php');
    exit;
}

$settings = $pdo->query('SELECT * FROM settings ORDER BY id')->fetchAll();

// Group into sections
$sections = [
    'Homepage Content' => ['hero_title','hero_subtitle','announcement'],
    'Social & Contact'  => ['facebook_url','instagram_url','whatsapp_number'],
    'SEO'              => ['meta_description'],
];

include __DIR__ . '/../includes/header.php';
?>
<style>body{background:var(--gray-100)} main{padding:0}</style>

<div class="admin-wrap">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <div class="admin-content">
        <div class="mb-4">
            <h2 style="font-family:'Playfair Display',serif;color:var(--navy);font-weight:800">Site Settings</h2>
            <p class="text-muted">Manage content shown on the website. These changes appear instantly for visitors.</p>
        </div>
        <?php show_flash(); ?>

        <form method="POST" id="settingsForm">
            <?= csrf_field() ?>

            <!-- Map settings by key for easy lookup -->
            <?php
            $setting_map = [];
            foreach ($settings as $s) $setting_map[$s['setting_key']] = $s;
            ?>

            <?php foreach ($sections as $section_title => $keys): ?>
            <div class="bf-card mb-4 p-4" style="border-radius:var(--radius)">
                <h5 class="fw-bold mb-4" style="color:var(--navy);border-bottom:2px solid var(--gold);padding-bottom:.5rem">
                    <?= $section_title ?>
                </h5>
                <div class="row g-3">
                    <?php foreach ($keys as $key):
                        $s = $setting_map[$key] ?? null;
                        if (!$s) continue;
                        $is_long = strlen($s['setting_val'] ?? '') > 80 || in_array($key, ['hero_subtitle','meta_description']);
                    ?>
                    <div class="<?= $is_long ? 'col-12' : 'col-md-6' ?>">
                        <label class="bf-label" for="s_<?= e($key) ?>"><?= e($s['label']) ?></label>
                        <?php if ($is_long): ?>
                        <textarea name="settings[<?= e($key) ?>]" id="s_<?= e($key) ?>" class="bf-input" rows="3"><?= e($s['setting_val'] ?? '') ?></textarea>
                        <?php else: ?>
                        <input type="text" name="settings[<?= e($key) ?>]" id="s_<?= e($key) ?>" class="bf-input"
                            value="<?= e($s['setting_val'] ?? '') ?>">
                        <?php endif; ?>
                        <small class="text-muted">Key: <code><?= e($key) ?></code></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Any remaining settings not in sections -->
            <?php
            $all_keyed = array_merge(...array_values($sections));
            $remaining = array_filter($settings, fn($s) => !in_array($s['setting_key'], $all_keyed));
            ?>
            <?php if ($remaining): ?>
            <div class="bf-card mb-4 p-4" style="border-radius:var(--radius)">
                <h5 class="fw-bold mb-4" style="color:var(--navy);border-bottom:2px solid var(--gold);padding-bottom:.5rem">Other Settings</h5>
                <div class="row g-3">
                    <?php foreach ($remaining as $s): ?>
                    <div class="col-md-6">
                        <label class="bf-label"><?= e($s['label']) ?></label>
                        <input type="text" name="settings[<?= e($s['setting_key']) ?>]" class="bf-input" value="<?= e($s['setting_val'] ?? '') ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-gold px-5 py-2">
                    <i class="fas fa-save me-2"></i>Save All Settings
                </button>
                <a href="<?= SITE_URL ?>/" target="_blank" class="btn btn-navy py-2">
                    <i class="fas fa-eye me-2"></i>Preview Site
                </a>
            </div>
        </form>

        <!-- Info Box -->
        <div class="mt-4 p-3 rounded-3" style="background:rgba(198,40,40,0.06);border:1px solid rgba(198,40,40,.15)">
            <h6 class="fw-bold" style="color:var(--navy)"><i class="fas fa-info-circle me-2 text-gold"></i>Note</h6>
            <p class="mb-0 text-muted" style="font-size:.875rem">
                These settings are stored in the database and control content on the public website.
                For server credentials (DB host, passwords, site URL), edit <code>includes/config.php</code> directly.
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
