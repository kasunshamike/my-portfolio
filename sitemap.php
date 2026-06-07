<?php
require_once __DIR__ . '/config/config.php';

header('Content-Type: application/xml; charset=utf-8');

$base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$root = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$baseUrl = $base . ($root === '/' ? '' : $root);

$pages = [
    ['loc' => $baseUrl . '/index.php', 'priority' => '1.0'],
    ['loc' => $baseUrl . '/about.php', 'priority' => '0.8'],
    ['loc' => $baseUrl . '/projects.php', 'priority' => '0.9'],
    ['loc' => $baseUrl . '/blog.php', 'priority' => '0.8'],
    ['loc' => $baseUrl . '/contact.php', 'priority' => '0.7'],
];

$stmt = getDB()->query('SELECT slug, published_at FROM blog_posts ORDER BY published_at DESC');
while ($post = $stmt->fetch()) {
    $pages[] = ['loc' => $baseUrl . '/blog-post.php?slug=' . urlencode($post['slug']), 'priority' => '0.6', 'lastmod' => date('Y-m-d', strtotime($post['published_at']))];
}

$stmt = getDB()->query('SELECT id, updated_at FROM projects');
while ($p = $stmt->fetch()) {
    $pages[] = ['loc' => $baseUrl . '/demo.php?id=' . $p['id'], 'priority' => '0.7', 'lastmod' => date('Y-m-d', strtotime($p['updated_at']))];
}

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $page): ?>
  <url>
    <loc><?= htmlspecialchars($page['loc']) ?></loc>
    <?php if (!empty($page['lastmod'])): ?><lastmod><?= $page['lastmod'] ?></lastmod><?php endif; ?>
    <priority><?= $page['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
