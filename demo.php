<?php
require_once __DIR__ . '/config/config.php';

$id = (int)($_GET['id'] ?? 0);
$project = $id ? get_project($id) : null;

if (!$project) {
    flash('danger', 'Project not found.');
    redirect(asset_url('projects.php'));
}

increment_project_views($id);

$meta = seo_meta([
    'title' => e($project['title']) . ' | Live Demo',
    'description' => mb_strimwidth($project['description'], 0, 160),
]);

$screenshots = [];
if (!empty($project['screenshots'])) {
    $screenshots = array_filter(array_map('trim', explode(',', $project['screenshots'])));
}

require __DIR__ . '/includes/header.php';
?>

<section class="demo-viewer section-padding" id="demoViewer" data-protected="true">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(asset_url('projects.php')) ?>">Projects</a></li>
                <li class="breadcrumb-item active"><?= e($project['title']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <h1 class="mb-3"><?= e($project['title']) ?></h1>
                <span class="badge bg-primary mb-3"><?= e($project['category']) ?></span>
                <p class="text-muted"><?= e($project['technologies']) ?></p>

                <?php if (!empty($project['demo_link'])): ?>
                <div class="demo-iframe-wrap mb-4 no-select">
                    <iframe src="<?= e($project['demo_link']) ?>" title="<?= e($project['title']) ?> Live Demo" class="demo-iframe" loading="lazy" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"></iframe>
                </div>
                <?php endif; ?>

                <?php if (!empty($project['video_url'])): ?>
                <div class="demo-video-wrap mb-4 no-select">
                    <video class="demo-video w-100 rounded" controls controlsList="nodownload noplaybackrate" disablePictureInPicture oncontextmenu="return false;">
                        <source src="<?= e(asset_url($project['video_url'])) ?>" type="video/mp4">
                    </video>
                </div>
                <?php endif; ?>

                <?php if (!empty($screenshots)): ?>
                <div class="demo-screenshots mb-4">
                    <h5 class="mb-3">Screenshots</h5>
                    <div class="row g-3">
                        <?php foreach ($screenshots as $shot): ?>
                        <div class="col-6 col-md-4">
                            <img src="<?= e(asset_url($shot)) ?>" alt="Screenshot" class="img-fluid rounded screenshot-img no-drag" loading="lazy" draggable="false">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="demo-sidebar sticky-top">
                    <h5>About This Project</h5>
                    <p><?= nl2br(e($project['description'])) ?></p>
                    <?php if (!empty($project['explanation'])): ?>
                    <h6 class="mt-4">Details</h6>
                    <p class="text-muted"><?= nl2br(e($project['explanation'])) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($project['demo_link'])): ?>
                    <a href="<?= e($project['demo_link']) ?>" target="_blank" rel="noopener" class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Open Full Demo
                    </a>
                    <?php endif; ?>
                    <a href="<?= e(asset_url('projects.php')) ?>" class="btn btn-outline-light w-100 mt-2">Back to Projects</a>
                    <p class="small text-muted mt-3 mb-0"><i class="bi bi-shield-lock me-1"></i>Portfolio preview only. Downloads disabled.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?= e(asset_url('assets/js/demo-protection.js')) ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
