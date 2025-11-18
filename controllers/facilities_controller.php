<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Facility.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class FacilitiesController {
    private Facility $facilities;
    private ActivityLog $logger;

    public function __construct() {
        $this->facilities = new Facility();
        $this->logger = new ActivityLog();
    }

    public function index(array $query = []): array {
        // Editors are not allowed to manage facilities
        require_admin();
        return $this->facilities->getAll();
    }

    public function detail(int $id): array {
        require_admin();
        return $this->facilities->getById($id);
    }

    public function store(array $post, array $files = []): array {
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'name' => $post['name'] ?? '',
            'description' => $post['description'] ?? '',
            'location' => $post['location'] ?? null,
        ]);
        if (isset($files['image'])) {
            $upload = handle_upload($files['image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['image_path'] = $upload['path'];
        }
        $res = $this->facilities->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'create',
                'module' => 'facilities',
                'description' => 'Created facility: ' . ($data['name'] ?? ''),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function update(int $id, array $post, array $files = []): array {
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'name' => $post['name'] ?? null,
            'description' => $post['description'] ?? null,
            'location' => $post['location'] ?? null,
        ]);
        if (isset($files['image'])) {
            $upload = handle_upload($files['image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['image_path'] = $upload['path'];
        }
        $res = $this->facilities->update($id, $data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'update',
                'module' => 'facilities',
                'description' => 'Updated facility ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function delete(int $id, array $post): array {
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $res = $this->facilities->delete($id);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'delete',
                'module' => 'facilities',
                'description' => 'Deleted facility ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }
}