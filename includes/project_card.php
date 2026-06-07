<?php
/** @var array $project */
$img = !empty($project['image']) ? asset_url($project['image']) : asset_url('assets/images/project-placeholder.svg');
?>
<div class="project-card h-100">
    <div class="project-card-img-wrap">
        <img src="<?= e($img) ?>" alt="<?= e($project['title']) ?>" class="project-card-img" loading="lazy">
        <div class="project-card-overlay">
            <a href="<?= e(asset_url('demo.php?id=' . (int)$project['id'])) ?>" class="btn btn-primary btn-sm">View Live Demo</a>
        </div>
    </div>
    <div class="project-card-body">
        <span class="badge bg-primary-subtle text-primary mb-2"><?= e($project['category']) ?></span>
        <h5 class="project-card-title"><?= e($project['title']) ?></h5>
        <p class="project-card-desc text-muted"><?= e(mb_strimwidth($project['description'], 0, 120, '...')) ?></p>
        <p class="small text-muted mb-0"><i class="bi bi-code-slash me-1"></i><?= e($project['technologies']) ?></p>
    </div>
</div>
