<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/config.php';

function require_admin_auth(): void
{
    if (!is_admin_logged_in()) {
        redirect(asset_url('admin/login.php'));
    }
}
