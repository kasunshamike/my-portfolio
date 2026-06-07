<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    getDB()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([$id]);
    redirect(asset_url('admin/messages.php'));
}

$messages = getDB()->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
$pageTitle = 'Messages';
require __DIR__ . '/includes/admin_header.php';
?>

<h1 class="h3 mb-4">Contact Messages</h1>

<div class="admin-card">
    <?php if (empty($messages)): ?>
    <p class="text-muted mb-0">No messages yet.</p>
    <?php else: ?>
    <?php foreach ($messages as $m): ?>
    <div class="message-item p-3 mb-3 rounded <?= $m['is_read'] ? '' : 'border border-primary' ?>">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <strong><?= e($m['name']) ?></strong>
                <span class="text-muted ms-2">&lt;<?= e($m['email']) ?>&gt;</span>
                <?php if ($m['is_project_request']): ?><span class="badge bg-info ms-2">Project Request</span><?php endif; ?>
            </div>
            <small class="text-muted"><?= date('M j, Y H:i', strtotime($m['created_at'])) ?></small>
        </div>
        <p class="mb-2"><?= nl2br(e($m['message'])) ?></p>
        <?php if (!$m['is_read']): ?>
        <a href="?read=<?= (int)$m['id'] ?>" class="btn btn-sm btn-outline-primary">Mark as Read</a>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
