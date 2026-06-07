<?php
require_once __DIR__ . '/config/config.php';

$meta = seo_meta([
    'title' => 'Contact | ' . setting('site_name'),
    'description' => 'Get in touch or request a new project.',
]);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $isRequest = isset($_POST['request_project']) ? 1 : 0;

        if ($name === '' || strlen($name) > 100) {
            $errors[] = 'Please enter a valid name.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($message === '' || strlen($message) > 5000) {
            $errors[] = 'Please enter a message (max 5000 characters).';
        }

        if (empty($errors)) {
            $stmt = getDB()->prepare('INSERT INTO contact_messages (name, email, message, is_project_request) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $message, $isRequest]);
            flash('success', $isRequest ? 'Project request sent successfully!' : 'Message sent successfully!');
            redirect(asset_url('contact.php'));
        }
    }
}

$flash = get_flash();
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero section-padding">
    <div class="container">
        <span class="section-tag">Contact</span>
        <h1 class="section-title display-5">Get In Touch</h1>
        <p class="text-muted">Send a message or request a new project collaboration.</p>
    </div>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-5 justify-content-center">
            <div class="col-lg-5">
                <div class="contact-info-card">
                    <h5>Contact Information</h5>
                    <?php if ($email = setting('email_contact')): ?>
                    <p><i class="bi bi-envelope me-2 text-primary"></i><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
                    <?php endif; ?>
                    <?php if ($phone = setting('phone')): ?>
                    <p><i class="bi bi-telephone me-2 text-primary"></i><?= e($phone) ?></p>
                    <?php endif; ?>
                    <div class="social-links mt-4">
                        <?php if ($gh = setting('github_url')): ?><a href="<?= e($gh) ?>" target="_blank" rel="noopener"><i class="bi bi-github"></i></a><?php endif; ?>
                        <?php if ($li = setting('linkedin_url')): ?><a href="<?= e($li) ?>" target="_blank" rel="noopener"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                        <?php if ($ig = setting('instagram_url')): ?><a href="<?= e($ig) ?>" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a><?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endif; ?>
                <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?= e($err) ?></div>
                <?php endforeach; ?>

                <form method="post" class="contact-form" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required maxlength="100" value="<?= e($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required maxlength="150" value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required maxlength="5000"><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="request_project" name="request_project" value="1" <?= !empty($_POST['request_project']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="request_project">Request a Project</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
