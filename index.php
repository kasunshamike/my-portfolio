<?php
require_once __DIR__ . '/config/config.php';

$meta = seo_meta([
    'title' => setting('site_name') . ' | ' . setting('developer_role'),
    'description' => setting('site_description'),
]);

$featured = get_featured_projects(6);
$skills = get_skills();
$testimonials = get_testimonials(3);
$blogPosts = get_blog_posts(3);

require __DIR__ . '/includes/header.php';
$flash = get_flash();
?>

<?php if ($flash): ?>
<div class="container mt-5 pt-5">
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container position-relative">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-7">
                <p class="hero-label mb-3">Hello, I'm</p>
                <h1 class="hero-title display-3 fw-bold mb-3"><?= e(setting('site_name')) ?></h1>
                <h2 class="hero-role h4 text-gradient mb-4"><?= e(setting('developer_role')) ?></h2>
                <p class="hero-text lead mb-4"><?= e(setting('hero_intro')) ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= e(asset_url('projects.php')) ?>" class="btn btn-primary btn-lg px-4">View Projects</a>
                    <a href="<?= e(asset_url('contact.php')) ?>" class="btn btn-outline-light btn-lg px-4">Contact Me</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <div class="hero-avatar-wrap">
                    <img src="<?= e(asset_url(setting('profile_image', 'assets/images/profile.svg'))) ?>" alt="<?= e(setting('site_name')) ?>" class="hero-avatar" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" id="featured">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-tag">Portfolio</span>
            <h2 class="section-title">Featured Projects</h2>
            <p class="text-muted">Live demos showcasing my best work</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $project): ?>
            <div class="col-md-6 col-lg-4">
                <?php include __DIR__ . '/includes/project_card.php'; ?>
            </div>
            <?php endforeach; ?>
            <?php if (empty($featured)): ?>
            <div class="col-12 text-center text-muted">No featured projects yet.</div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= e(asset_url('projects.php')) ?>" class="btn btn-outline-primary">View All Projects</a>
        </div>
    </div>
</section>

<section class="section-padding bg-dark-soft" id="skills-preview">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-tag">Expertise</span>
            <h2 class="section-title">Skills Preview</h2>
        </div>
        <div class="row g-4">
            <?php
            $byCat = ['frontend' => [], 'backend' => [], 'tools' => []];
            foreach ($skills as $s) {
                $byCat[$s['category']][] = $s;
            }
            $labels = ['frontend' => 'Frontend', 'backend' => 'Backend', 'tools' => 'Tools'];
            foreach ($labels as $cat => $label):
            ?>
            <div class="col-md-4">
                <div class="skill-card h-100">
                    <h5 class="mb-3"><?= e($label) ?></h5>
                    <?php foreach ($byCat[$cat] as $skill): ?>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span><?= e($skill['name']) ?></span>
                            <span class="text-muted"><?= (int)$skill['proficiency'] ?>%</span>
                        </div>
                        <div class="progress skill-progress">
                            <div class="progress-bar" style="width: <?= (int)$skill['proficiency'] ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($testimonials)): ?>
<section class="section-padding" id="testimonials">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-tag">Testimonials</span>
            <h2 class="section-title">What People Say</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <p class="testimonial-text">"<?= e($t['comment']) ?>"</p>
                    <div class="d-flex align-items-center mt-4">
                        <?php if (!empty($t['photo'])): ?>
                        <img src="<?= e(asset_url($t['photo'])) ?>" alt="<?= e($t['name']) ?>" class="testimonial-photo me-3" loading="lazy">
                        <?php else: ?>
                        <div class="testimonial-photo placeholder me-3"><i class="bi bi-person"></i></div>
                        <?php endif; ?>
                        <div>
                            <strong><?= e($t['name']) ?></strong>
                            <p class="mb-0 text-muted small"><?= e($t['role']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($blogPosts)): ?>
<section class="section-padding bg-dark-soft" id="blog-preview">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-tag">Blog</span>
            <h2 class="section-title">Latest Articles</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($blogPosts as $post): ?>
            <div class="col-md-4">
                <article class="blog-card h-100">
                    <?php if (!empty($post['image'])): ?>
                    <a href="<?= e(asset_url('blog-post.php?slug=' . urlencode($post['slug']))) ?>">
                        <img src="<?= e(asset_url($post['image'])) ?>" alt="<?= e($post['title']) ?>" class="blog-card-img" loading="lazy">
                    </a>
                    <?php endif; ?>
                    <div class="blog-card-body">
                        <time class="text-muted small"><?= date('M j, Y', strtotime($post['published_at'])) ?></time>
                        <h5 class="mt-2"><a href="<?= e(asset_url('blog-post.php?slug=' . urlencode($post['slug']))) ?>"><?= e($post['title']) ?></a></h5>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= e(asset_url('blog.php')) ?>" class="btn btn-outline-primary">Read Blog</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-section section-padding">
    <div class="container text-center">
        <h2 class="mb-3">Let's Build Something Great</h2>
        <p class="lead text-muted mb-4">Have a project in mind? I'd love to hear from you.</p>
        <a href="<?= e(asset_url('contact.php')) ?>" class="btn btn-primary btn-lg">Get In Touch</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
