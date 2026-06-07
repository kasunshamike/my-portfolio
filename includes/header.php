<?php
/** @var array $meta */
$meta = $meta ?? seo_meta();
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($meta['title']) ?></title>
    <meta name="description" content="<?= e($meta['description']) ?>">
    <meta name="author" content="<?= e(setting('site_name')) ?>">
    <meta property="og:title" content="<?= e($meta['title']) ?>">
    <meta property="og:description" content="<?= e($meta['description']) ?>">
    <meta property="og:image" content="<?= e($meta['image']) ?>">
    <meta property="og:url" content="<?= e($meta['url']) ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="<?= e($meta['url']) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
    <?php if ($ga = setting('google_analytics_id')): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= e($ga) ?>');
    </script>
    <?php endif; ?>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top glass-nav" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(asset_url('index.php')) ?>">
            <span class="brand-dot"></span><?= e(setting('site_name', 'Portfolio')) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>" href="<?= e(asset_url('index.php')) ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= e(asset_url('about.php')) ?>">About</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'projects' ? 'active' : '' ?>" href="<?= e(asset_url('projects.php')) ?>">Projects</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'blog' ? 'active' : '' ?>" href="<?= e(asset_url('blog.php')) ?>">Blog</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= e(asset_url('contact.php')) ?>">Contact</a></li>
                <?php if (setting('resume_file')): ?>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-outline-light btn-sm" href="<?= e(asset_url('resume.php')) ?>">
                        <i class="bi bi-download me-1"></i>Resume
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="main-content">
