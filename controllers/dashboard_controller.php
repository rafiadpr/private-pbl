<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Settings.php';

class DashboardController {
    private Settings $settings;

    public function __construct() {
        $this->settings = new Settings();
    }

    public function refresh(array $post = []): array {
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        return $this->settings->refreshDashboard();
    }

    public function refreshAllViews(array $post = []): array {
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        return $this->settings->refreshAllViews();
    }
}
