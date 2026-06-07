<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $technologies = trim($_POST['technologies'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $demoLink = trim($_POST['demo_link'] ?? '');
        $videoUrl = trim($_POST['video_url'] ?? '');
        $explanation = trim($_POST['explanation'] ?? '');
        $screenshots = trim($_POST['screenshots'] ?? '');
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $imagePath = null;

        if ($title === '') $errors[] = 'Title is required.';
        if ($description === '') $errors[] = 'Description is required.';

        if (!empty($_FILES['image']['name'])) {
            $upload = validate_image_upload($_FILES['image']);
            if (!$upload['ok']) {
                $errors[] = $upload['error'];
            } else {
                $imagePath = $upload['filename'];
            }
        }

        if (empty($errors)) {
            $stmt = getDB()->prepare('INSERT INTO projects (title, description, technologies, category, image, demo_link, video_url, explanation, screenshots, is_featured) VALUES (?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$title, $description, $technologies, $category, $imagePath, $demoLink, $videoUrl, $explanation, $screenshots, $isFeatured]);
            flash('success', 'Project added successfully.');
            redirect(asset_url('admin/projects.php'));
        }
    }
}

$pageTitle = 'Add Project';
require __DIR__ . '/includes/admin_header.php';
?>

<h1 class="h3 mb-4">Add Project</h1>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Title *</label>
            <input type="text" name="title" class="form-control" required value="<?= e($_POST['title'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?= e($_POST['category'] ?? 'Web Application') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Description *</label>
            <textarea name="description" class="form-control" rows="4" required><?= e($_POST['description'] ?? '') ?></textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Technologies</label>
            <input type="text" name="technologies" class="form-control" placeholder="PHP, MySQL, Bootstrap" value="<?= e($_POST['technologies'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Live Demo Link</label>
            <input type="url" name="demo_link" class="form-control" value="<?= e($_POST['demo_link'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Video URL (path in uploads)</label>
            <input type="text" name="video_url" class="form-control" placeholder="uploads/demo.mp4" value="<?= e($_POST['video_url'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Screenshots (comma-separated paths)</label>
            <input type="text" name="screenshots" class="form-control" placeholder="uploads/s1.jpg, uploads/s2.jpg" value="<?= e($_POST['screenshots'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Explanation</label>
            <textarea name="explanation" class="form-control" rows="3"><?= e($_POST['explanation'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Project Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_featured" class="form-check-input" id="featured" value="1" <?= !empty($_POST['is_featured']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="featured">Featured on homepage</label>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-4">Save Project</button>
    <a href="projects.php" class="btn btn-outline-secondary mt-4">Cancel</a>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
