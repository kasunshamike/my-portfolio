<?php
require_once __DIR__ . '/config/config.php';

$meta = seo_meta([
    'title' => 'About | ' . setting('site_name'),
    'description' => 'Learn about my background, education, and career goals.',
]);

$skills = get_skills();

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero section-padding">
    <div class="container">
        <span class="section-tag">About Me</span>
        <h1 class="section-title display-5">Who I Am</h1>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4 text-center">
                <img src="<?= e(asset_url(setting('profile_image', 'assets/images/profile.svg'))) ?>" alt="<?= e(setting('site_name')) ?>" class="about-profile-img rounded-4 shadow" loading="lazy">
            </div>
            <div class="col-lg-8">
                <h3 class="mb-3">Introduction</h3>
                <p class="lead text-muted"><?= e(setting('about_intro')) ?></p>

                <div class="about-block mt-4">
                    <h5><i class="bi bi-mortarboard me-2 text-primary"></i>Education</h5>
                    <p class="text-muted"><?= e(setting('about_education')) ?></p>
                </div>
                <div class="about-block mt-4">
                    <h5><i class="bi bi-laptop me-2 text-primary"></i>Technical Background</h5>
                    <p class="text-muted"><?= e(setting('about_background')) ?></p>
                </div>
                <div class="about-block mt-4">
                    <h5><i class="bi bi-book me-2 text-primary"></i>Training Experience</h5>
                    <p class="text-muted"><?= e(setting('about_training')) ?></p>
                </div>
                <div class="about-block mt-4">
                    <h5><i class="bi bi-bullseye me-2 text-primary"></i>Career Goals</h5>
                    <p class="text-muted"><?= e(setting('about_goals')) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-dark-soft">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-tag">Skills</span>
            <h2 class="section-title">Technical Skills</h2>
        </div>
        <div class="row g-4">
            <?php
            $byCat = ['frontend' => 'Frontend', 'backend' => 'Backend', 'tools' => 'Tools'];
            foreach ($byCat as $cat => $label):
                $catSkills = array_filter($skills, fn($s) => $s['category'] === $cat);
            ?>
            <div class="col-md-4">
                <div class="skill-card h-100">
                    <h5 class="mb-4"><?= e($label) ?></h5>
                    <?php foreach ($catSkills as $skill): ?>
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

<?php require __DIR__ . '/includes/footer.php'; ?>
