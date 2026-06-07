<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $role = trim($_POST['role'] ?? '');
        $comment = trim($_POST['comment'] ?? '');
        $photoPath = null;

        if ($name === '' || $comment === '') {
            $errors[] = 'Name and comment are required.';
        }

        if (!empty($_FILES['photo']['name'])) {
            $upload = validate_image_upload($_FILES['photo']);
            if (!$upload['ok']) {
                $errors[] = $upload['error'];
            } else {
                $photoPath = $upload['filename'];
            }
        }

        if (empty($errors)) {
            $stmt = getDB()->prepare('INSERT INTO testimonials (name, photo, role, comment) VALUES (?,?,?,?)');
            $stmt->execute([$name, $photoPath, $role, $comment]);
            flash('success', 'Testimonial added.');
            redirect(asset_url('admin/testimonials.php'));
        }
    }
}

$pageTitle = 'Add Testimonial';
require __DIR__ . '/includes/admin_header.php';
?>

<h1 class="h3 mb-4">Add Testimonial</h1>
<?php foreach ($errors as $e): ?><div class="alert alert-danger"><?= e($e) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Role</label>
        <input type="text" name="role" class="form-control" placeholder="Client, Teacher, etc.">
    </div>
    <div class="mb-3">
        <label class="form-label">Photo</label>
        <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="mb-3">
        <label class="form-label">Comment *</label>
        <textarea name="comment" class="form-control" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
