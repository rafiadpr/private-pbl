<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/ContactMessage.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class ContactController {
    private ContactMessage $messages;
    private ActivityLog $logger;

    public function __construct() {
        $this->messages = new ContactMessage();
        $this->logger = new ActivityLog();
    }

    public function sendMessage(array $post): array {
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = [
            'name' => sanitize_str($post['name'] ?? ''),
            'email' => sanitize_str($post['email'] ?? ''),
            'message' => sanitize_str($post['message'] ?? ''),
        ];
        $res = $this->messages->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => null,
                'action' => 'create',
                'module' => 'contact',
                'description' => 'New contact message from ' . $data['email'],
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }
}
