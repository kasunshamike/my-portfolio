<?php
require_once __DIR__ . '/config/config.php';

$meta = seo_meta([
    'title' => 'Blog | ' . setting('site_name'),
    'description' => 'Articles about web development, PHP, and technology.',
]);

$posts = get_blog_posts(50);

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero section-padding">
    <div class="container">
        <span class="section-tag">Blog</span>
        <h1 class="section-title display-5">Articles & Insights</h1>
        <p class="text-muted">Thoughts on development, tutorials, and industry trends.</p>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4">
                <article class="blog-card h-100">
                    <?php if (!empty($post['image'])): ?>
                    <a href="<?= e(asset_url('blog-post.php?slug=' . urlencode($post['slug']))) ?>">
                        <img src="<?= e(asset_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="blog-card-img" loading="lazy">
                    </a>
                    <?php else: ?>
                    <div class="blog-card-img placeholder d-flex align-items-center justify-content-center">
                        <i class="bi bi-journal-text display-4 text-muted"></i>
                    </div>
                    <?php endif; ?>
                    <div class="blog-card-body">
                        <time class="text-muted small"><?= date('F j, Y', strtotime($post['published_at'])) ?></time>
                        <h5 class="mt-2 mb-2">
                            <a href="<?= e(asset_url('blog-post.php?slug=' . urlencode($post['slug']))) ?>" class="text-decoration-none"><?= e($post['title']) ?></a>
                        </h5>
                        <p class="text-muted small"><?= e(strip_tags(mb_strimwidth($post['content'], 0, 120, '...'))) ?></p>
                        <a href="<?= e(asset_url('blog-post.php?slug=' . urlencode($post['slug']))) ?>" class="btn btn-sm btn-outline-primary">Read More</a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
            <?php if (empty($posts)): ?>
            <div class="col-12 text-center py-5 text-muted">
                <p>No blog posts yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
