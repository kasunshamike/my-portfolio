<?php
require_once __DIR__ . '/config/config.php';

$slug = trim($_GET['slug'] ?? '');
$post = $slug ? get_blog_by_slug($slug) : null;

if (!$post) {
    flash('danger', 'Blog post not found.');
    redirect(asset_url('blog.php'));
}

$meta = seo_meta([
    'title' => $post['title'] . ' | Blog',
    'description' => strip_tags(mb_strimwidth($post['content'], 0, 160)),
    'image' => !empty($post['image']) ? asset_url($post['image']) : asset_url(setting('profile_image')),
]);

require __DIR__ . '/includes/header.php';
?>

<article class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= e(asset_url('blog.php')) ?>">Blog</a></li>
                        <li class="breadcrumb-item active"><?= e($post['title']) ?></li>
                    </ol>
                </nav>
                <time class="text-muted"><?= date('F j, Y', strtotime($post['published_at'])) ?></time>
                <h1 class="display-6 fw-bold my-3"><?= e($post['title']) ?></h1>
                <?php if (!empty($post['image'])): ?>
                <img src="<?= e(asset_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="img-fluid rounded-4 mb-4 w-100" loading="lazy">
                <?php endif; ?>
                <div class="blog-content">
                    <?= $post['content'] ?>
                </div>
                <a href="<?= e(asset_url('blog.php')) ?>" class="btn btn-outline-primary mt-4">← Back to Blog</a>
            </div>
        </div>
    </div>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
