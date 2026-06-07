</main>
<footer class="site-footer">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <h5 class="text-white mb-2"><?= e(setting('site_name')) ?></h5>
                <p class="text-muted mb-0"><?= e(setting('site_tagline')) ?></p>
            </div>
            <div class="col-lg-4 text-lg-center">
                <div class="social-links">
                    <?php if ($gh = setting('github_url')): ?>
                    <a href="<?= e($gh) ?>" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github"></i></a>
                    <?php endif; ?>
                    <?php if ($li = setting('linkedin_url')): ?>
                    <a href="<?= e($li) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <?php endif; ?>
                    <?php if ($ig = setting('instagram_url')): ?>
                    <a href="<?= e($ig) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <p class="mb-0 text-muted">&copy; <?= date('Y') ?> <?= e(setting('site_name')) ?>. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset_url('assets/js/script.js')) ?>"></script>
</body>
</html>
