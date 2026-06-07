<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$items = get_testimonials(100);
$pageTitle = 'Testimonials';
require __DIR__ . '/includes/admin_header.php';
$flash = get_flash();
?>

<h1 class="h3 mb-4">Testimonials <a href="add_testimonial.php" class="btn btn-sm btn-primary float-end">Add New</a></h1>
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>

<div class="table-responsive admin-card">
    <table class="table table-dark table-hover mb-0">
        <thead><tr><th>Name</th><th>Role</th><th>Comment</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($items as $t): ?>
            <tr>
                <td><?= e($t['name']) ?></td>
                <td><?= e($t['role']) ?></td>
                <td><?= e(mb_strimwidth($t['comment'], 0, 60, '...')) ?></td>
                <td>
                    <form method="post" action="delete_testimonial.php" class="d-inline" onsubmit="return confirm('Delete?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
