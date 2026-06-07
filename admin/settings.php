<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$errors = [];
$success = false;

$keys = [
    'site_name', 'site_tagline', 'site_description', 'developer_role', 'hero_intro',
    'about_intro', 'about_education', 'about_background', 'about_training', 'about_goals',
    'email_contact', 'phone', 'github_url', 'linkedin_url', 'instagram_url',
    'google_analytics_id', 'github_username', 'github_integration_enabled',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
        foreach ($keys as $key) {
            if ($key === 'github_integration_enabled') {
                update_setting($key, isset($_POST[$key]) ? '1' : '0');
            } else {
                update_setting($key, trim($_POST[$key] ?? ''));
            }
        }

        if (!empty($_FILES['profile_image']['name'])) {
            $upload = validate_image_upload($_FILES['profile_image']);
            if ($upload['ok']) {
                update_setting('profile_image', $upload['filename']);
            } else {
                $errors[] = $upload['error'];
            }
        }

        if (!empty($_FILES['resume']['name'])) {
            $file = $_FILES['resume'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($ext !== 'pdf') {
                $errors[] = 'Resume must be PDF only.';
            } elseif ($file['size'] > 10 * 1024 * 1024) {
                $errors[] = 'Resume too large (max 10MB).';
            } else {
                if (!is_dir(RESUME_DIR)) {
                    mkdir(RESUME_DIR, 0755, true);
                }
                $dest = RESUME_DIR . 'resume.pdf';
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    update_setting('resume_file', 'assets/resume/resume.pdf');
                } else {
                    $errors[] = 'Could not save resume.';
                }
            }
        }

        if (empty($errors)) {
            flash('success', 'Settings saved.');
            redirect(asset_url('admin/settings.php'));
        }
    }
}

$settings = get_settings();
$pageTitle = 'Site Settings';
require __DIR__ . '/includes/admin_header.php';
$flash = get_flash();
?>

<h1 class="h3 mb-4">Site Settings</h1>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <h5 class="mb-3">Profile & Hero</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Developer Role</label><input type="text" name="developer_role" class="form-control" value="<?= e($settings['developer_role'] ?? '') ?>"></div>
        <div class="col-12"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?= e($settings['site_tagline'] ?? '') ?>"></div>
        <div class="col-12"><label class="form-label">Site Description (SEO)</label><textarea name="site_description" class="form-control" rows="2"><?= e($settings['site_description'] ?? '') ?></textarea></div>
        <div class="col-12"><label class="form-label">Hero Intro</label><textarea name="hero_intro" class="form-control" rows="2"><?= e($settings['hero_intro'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Profile Image</label><input type="file" name="profile_image" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
        <div class="col-md-6"><label class="form-label">Resume (PDF only)</label><input type="file" name="resume" class="form-control" accept=".pdf"></div>
    </div>

    <h5 class="mb-3">About Page</h5>
    <div class="row g-3 mb-4">
        <div class="col-12"><label class="form-label">Introduction</label><textarea name="about_intro" class="form-control" rows="2"><?= e($settings['about_intro'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Education</label><textarea name="about_education" class="form-control" rows="2"><?= e($settings['about_education'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Technical Background</label><textarea name="about_background" class="form-control" rows="2"><?= e($settings['about_background'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Training</label><textarea name="about_training" class="form-control" rows="2"><?= e($settings['about_training'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Career Goals</label><textarea name="about_goals" class="form-control" rows="2"><?= e($settings['about_goals'] ?? '') ?></textarea></div>
    </div>

    <h5 class="mb-3">Contact & Social</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email_contact" class="form-control" value="<?= e($settings['email_contact'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($settings['phone'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">GitHub URL</label><input type="url" name="github_url" class="form-control" value="<?= e($settings['github_url'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">LinkedIn URL</label><input type="url" name="linkedin_url" class="form-control" value="<?= e($settings['linkedin_url'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Instagram URL</label><input type="url" name="instagram_url" class="form-control" value="<?= e($settings['instagram_url'] ?? '') ?>"></div>
    </div>

    <h5 class="mb-3">Integrations</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><label class="form-label">Google Analytics ID</label><input type="text" name="google_analytics_id" class="form-control" placeholder="G-XXXXXXXXXX" value="<?= e($settings['google_analytics_id'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">GitHub Username (API)</label><input type="text" name="github_username" class="form-control" value="<?= e($settings['github_username'] ?? '') ?>"></div>
        <div class="col-12">
            <div class="form-check">
                <input type="checkbox" name="github_integration_enabled" class="form-check-input" id="ghEnable" value="1" <?= ($settings['github_integration_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                <label class="form-check-label" for="ghEnable">Enable GitHub repository fetch on Projects page</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Save Settings</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
