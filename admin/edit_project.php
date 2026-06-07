<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$project = $id ? get_project($id) : null;
if (!$project) {
    flash('danger', 'Project not found.');
    redirect(asset_url('admin/projects.php'));
}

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
        $imagePath = $project['image'];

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
            $stmt = getDB()->prepare('UPDATE projects SET title=?, description=?, technologies=?, category=?, image=?, demo_link=?, video_url=?, explanation=?, screenshots=?, is_featured=? WHERE id=?');
            $stmt->execute([$title, $description, $technologies, $category, $imagePath, $demoLink, $videoUrl, $explanation, $screenshots, $isFeatured, $id]);
            flash('success', 'Project updated.');
            redirect(asset_url('admin/projects.php'));
        }
    }
}

$pageTitle = 'Edit Project';
require __DIR__ . '/includes/admin_header.php';
?>

<h1 class="h3 mb-4">Edit Project</h1>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Title *</label>
            <input type="text" name="title" class="form-control" required value="<?= e($_POST['title'] ?? $project['title']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?= e($_POST['category'] ?? $project['category']) ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Description *</label>
            <textarea name="description" class="form-control" rows="4" required><?= e($_POST['description'] ?? $project['description']) ?></textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Technologies</label>
            <input type="text" name="technologies" class="form-control" value="<?= e($_POST['technologies'] ?? $project['technologies']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Live Demo Link</label>
            <input type="url" name="demo_link" class="form-control" value="<?= e($_POST['demo_link'] ?? $project['demo_link']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Video URL</label>
            <input type="text" name="video_url" class="form-control" value="<?= e($_POST['video_url'] ?? $project['video_url']) ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Screenshots (comma-separated)</label>
            <input type="text" name="screenshots" class="form-control" value="<?= e($_POST['screenshots'] ?? $project['screenshots']) ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Explanation</label>
            <textarea name="explanation" class="form-control" rows="3"><?= e($_POST['explanation'] ?? $project['explanation']) ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Replace Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <?php if ($project['image']): ?><p class="small text-muted mt-1">Current: <?= e($project['image']) ?></p><?php endif; ?>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_featured" class="form-check-input" id="featured" value="1" <?= ($project['is_featured'] ?? 0) ? 'checked' : '' ?>>
                <label class="form-check-label" for="featured">Featured</label>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-4">Update Project</button>
    <a href="projects.php" class="btn btn-outline-secondary mt-4">Cancel</a>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
