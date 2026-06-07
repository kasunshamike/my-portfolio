<?php
/** @var string $pageTitle */
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset_url('assets/css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
<nav class="navbar navbar-dark bg-dark border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Portfolio CMS</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 admin-sidebar py-4">
            <nav class="nav flex-column">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-grid me-2"></i>Dashboard</a>
                <a class="nav-link" href="add_project.php"><i class="bi bi-plus-circle me-2"></i>Add Project</a>
                <a class="nav-link" href="projects.php"><i class="bi bi-folder me-2"></i>Projects</a>
                <a class="nav-link" href="add_blog.php"><i class="bi bi-journal-plus me-2"></i>Add Blog</a>
                <a class="nav-link" href="blogs.php"><i class="bi bi-journal-text me-2"></i>Blog Posts</a>
                <a class="nav-link" href="add_testimonial.php"><i class="bi bi-chat-quote me-2"></i>Add Testimonial</a>
                <a class="nav-link" href="testimonials.php"><i class="bi bi-people me-2"></i>Testimonials</a>
                <a class="nav-link" href="messages.php"><i class="bi bi-envelope me-2"></i>Messages</a>
                <a class="nav-link" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
                <hr class="border-secondary">
                <a class="nav-link" href="<?= e(asset_url('index.php')) ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>View Site</a>
            </nav>
        </aside>
        <main class="col-md-9 col-lg-10 admin-main py-4">
