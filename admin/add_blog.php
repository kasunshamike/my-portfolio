<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $slug = slugify($title);
        $imagePath = null;

        if ($title === '') $errors[] = 'Title is required.';
        if ($content === '') $errors[] = 'Content is required.';

        if (!empty($_FILES['image']['name'])) {
            $upload = validate_image_upload($_FILES['image']);
            if (!$upload['ok']) {
                $errors[] = $upload['error'];
            } else {
                $imagePath = $upload['filename'];
            }
        }

        if (empty($errors)) {
            $stmt = getDB()->prepare('INSERT INTO blog_posts (title, slug, image, content, published_at) VALUES (?,?,?,?,NOW())');
            $stmt->execute([$title, $slug, $imagePath, $content]);
            flash('success', 'Blog post added.');
            redirect(asset_url('admin/blogs.php'));
        }
    }
}

$pageTitle = 'Add Blog Post';
require __DIR__ . '/includes/admin_header.php';
?>

<h1 class="h3 mb-4">Add Blog Post</h1>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Title *</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Featured Image</label>
        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="mb-3">
        <label class="form-label">Content * (HTML allowed)</label>
        <textarea name="content" class="form-control" rows="12" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Publish</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
