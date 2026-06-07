<?php
require_once __DIR__ . '/config/config.php';

$meta = seo_meta([
    'title' => 'Projects | ' . setting('site_name'),
    'description' => 'Browse my portfolio projects with live demo previews.',
]);

$projects = get_all_projects();
$githubEnabled = setting('github_integration_enabled') === '1';
$githubUser = setting('github_username');
$githubRepos = [];

if ($githubEnabled && $githubUser) {
    $cacheFile = BASE_PATH . '/cache/github_repos.json';
    $repos = [];
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
        $repos = json_decode(file_get_contents($cacheFile), true) ?: [];
    } else {
        $url = 'https://api.github.com/users/' . urlencode($githubUser) . '/repos?sort=updated&per_page=6';
        $ctx = stream_context_create(['http' => ['header' => "User-Agent: Portfolio-CMS\r\n", 'timeout' => 10]]);
        $response = @file_get_contents($url, false, $ctx);
        if ($response) {
            $repos = json_decode($response, true) ?: [];
            if (!is_dir(BASE_PATH . '/cache')) {
                mkdir(BASE_PATH . '/cache', 0755, true);
            }
            file_put_contents($cacheFile, json_encode($repos));
        }
    }
    $githubRepos = is_array($repos) ? $repos : [];
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero section-padding">
    <div class="container">
        <span class="section-tag">Work</span>
        <h1 class="section-title display-5">My Projects</h1>
        <p class="text-muted">Live portfolio showcase — view demos only, no downloads.</p>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($projects as $project): ?>
            <div class="col-md-6 col-lg-4">
                <?php include __DIR__ . '/includes/project_card.php'; ?>
            </div>
            <?php endforeach; ?>
            <?php if (empty($projects)): ?>
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-folder2-open display-4 d-block mb-3"></i>
                <p>No projects published yet. Check back soon!</p>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($githubEnabled && !empty($githubRepos)): ?>
        <div class="mt-5 pt-5 border-top border-secondary">
            <div class="section-header mb-4">
                <span class="section-tag">GitHub</span>
                <h2 class="section-title h3">Public Repositories</h2>
            </div>
            <div class="row g-4">
                <?php foreach ($githubRepos as $repo):
                    if (!empty($repo['fork'])) continue;
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="github-card h-100">
                        <h5><i class="bi bi-github me-2"></i><?= e($repo['name'] ?? '') ?></h5>
                        <p class="text-muted small"><?= e(mb_strimwidth($repo['description'] ?? 'No description', 0, 100, '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <?php if (!empty($repo['language'])): ?>
                            <span class="badge bg-secondary"><?= e($repo['language']) ?></span>
                            <?php endif; ?>
                            <a href="<?= e($repo['html_url'] ?? '#') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">View Repo</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
