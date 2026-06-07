<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$posts = get_blog_posts(100);
$pageTitle = 'Blog Posts';
require __DIR__ . '/includes/admin_header.php';
$flash = get_flash();
?>

<h1 class="h3 mb-4">Blog Posts <a href="add_blog.php" class="btn btn-sm btn-primary float-end">Add New</a></h1>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>

<div class="table-responsive admin-card">
    <table class="table table-dark table-hover mb-0">
        <thead><tr><th>Title</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($posts as $p): ?>
            <tr>
                <td><?= e($p['title']) ?></td>
                <td><?= date('M j, Y', strtotime($p['published_at'])) ?></td>
                <td>
                    <form method="post" action="delete_blog.php" class="d-inline" onsubmit="return confirm('Delete?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
