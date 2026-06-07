<?php
require_once __DIR__ . '/includes/auth.php';
require_admin_auth();

$db = getDB();

$totalVisitors = (int)$db->query('SELECT COUNT(*) FROM visitors')->fetchColumn();
$totalProjects = (int)$db->query('SELECT COUNT(*) FROM projects')->fetchColumn();
$totalMessages = (int)$db->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
$unreadMessages = (int)$db->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

$dailyVisitors = $db->query("SELECT DATE(visit_time) as day, COUNT(*) as cnt FROM visitors WHERE visit_time >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY DATE(visit_time) ORDER BY day ASC")->fetchAll();

$popularProjects = $db->query('SELECT title, views FROM projects ORDER BY views DESC LIMIT 5')->fetchAll();

$recentMessages = $db->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentVisitors = $db->query('SELECT * FROM visitors ORDER BY visit_time DESC LIMIT 5')->fetchAll();

$labels = array_column($dailyVisitors, 'day');
$counts = array_column($dailyVisitors, 'cnt');

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/admin_header.php';
$flash = get_flash();
?>

<?php if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>

<h1 class="h3 mb-4">Dashboard</h1>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-people stat-icon text-primary"></i>
            <h3><?= $totalVisitors ?></h3>
            <p>Total Visitors</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-folder stat-icon text-success"></i>
            <h3><?= $totalProjects ?></h3>
            <p>Total Projects</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-envelope stat-icon text-warning"></i>
            <h3><?= $totalMessages ?></h3>
            <p>Messages (<?= $unreadMessages ?> unread)</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="bi bi-calendar-day stat-icon text-info"></i>
            <h3><?= count($dailyVisitors) ? array_sum($counts) : 0 ?></h3>
            <p>Last 7 Days</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <h5 class="mb-3">Daily Visitors (7 days)</h5>
            <canvas id="visitorsChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <h5 class="mb-3">Popular Projects</h5>
            <?php if (empty($popularProjects)): ?>
            <p class="text-muted mb-0">No data yet.</p>
            <?php else: ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($popularProjects as $p): ?>
                <li class="list-group-item bg-transparent d-flex justify-content-between px-0">
                    <span><?= e($p['title']) ?></span>
                    <span class="badge bg-primary"><?= (int)$p['views'] ?> views</span>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="admin-card">
            <h5 class="mb-3">Recent Messages</h5>
            <?php foreach ($recentMessages as $m): ?>
            <div class="border-bottom border-secondary py-2">
                <strong><?= e($m['name']) ?></strong>
                <?php if ($m['is_project_request']): ?><span class="badge bg-info ms-1">Project Request</span><?php endif; ?>
                <p class="small text-muted mb-0"><?= e(mb_strimwidth($m['message'], 0, 80, '...')) ?></p>
            </div>
            <?php endforeach; ?>
            <a href="messages.php" class="btn btn-sm btn-outline-primary mt-3">View All</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="admin-card">
            <h5 class="mb-3">Recent Activity</h5>
            <?php foreach ($recentVisitors as $v): ?>
            <div class="border-bottom border-secondary py-2 small">
                <span class="text-muted"><?= date('M j, H:i', strtotime($v['visit_time'])) ?></span>
                — <?= e($v['browser']) ?> / <?= e($v['device']) ?>
                <br><span class="text-muted"><?= e($v['page_url']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('visitorsChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels ?: ['No data']) ?>,
                datasets: [{
                    label: 'Visitors',
                    data: <?= json_encode($counts ?: [0]) ?>,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    }
});
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
