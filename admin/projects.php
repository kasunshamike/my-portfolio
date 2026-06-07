<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$projects = get_all_projects();
$pageTitle = 'Projects';
require __DIR__ . '/includes/admin_header.php';
$flash = get_flash();
?>

<h1 class="h3 mb-4">Projects <a href="add_project.php" class="btn btn-sm btn-primary float-end">Add New</a></h1>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>

<div class="table-responsive admin-card">
    <table class="table table-dark table-hover mb-0">
        <thead>
            <tr><th>Title</th><th>Category</th><th>Views</th><th>Featured</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $p): ?>
            <tr>
                <td><?= e($p['title']) ?></td>
                <td><?= e($p['category']) ?></td>
                <td><?= (int)$p['views'] ?></td>
                <td><?= $p['is_featured'] ? 'Yes' : 'No' ?></td>
                <td>
                    <a href="edit_project.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form method="post" action="delete_project.php" class="d-inline" onsubmit="return confirm('Delete this project?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($projects)): ?>
            <tr><td colspan="5" class="text-muted text-center">No projects yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
