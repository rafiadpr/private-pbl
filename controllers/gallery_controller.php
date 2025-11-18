<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Gallery.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class GalleryController {
    private Gallery $gallery;
    private ActivityLog $logger;

    public function __construct() {
        $this->gallery = new Gallery();
        $this->logger = new ActivityLog();
    }

    public function index(array $query = []): array {
        enforce_role_permissions('gallery', 'read');
        $search = $query['search'] ?? null;
        return $this->gallery->getAll(100, 0, $search);
    }

    public function detail(int $id): array {
        enforce_role_permissions('gallery', 'read');
        return $this->gallery->getById($id);
    }

    public function store(array $post, array $files = []): array {
        enforce_role_permissions('gallery', 'create');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? '',
            'description' => $post['description'] ?? '',
            'created_by' => current_user()['id'] ?? null,
        ]);
        if (isset($files['image'])) {
            $upload = handle_upload($files['image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['image_path'] = $upload['path'];
        }
        $res = $this->gallery->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'create',
                'module' => 'gallery',
                'description' => 'Added gallery item: ' . ($data['title'] ?? ''),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function update(int $id, array $post, array $files = []): array {
        enforce_role_permissions('gallery', 'update');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? null,
            'description' => $post['description'] ?? null,
        ]);
        if (isset($files['image'])) {
            $upload = handle_upload($files['image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['image_path'] = $upload['path'];
        }
        $res = $this->gallery->update($id, $data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'update',
                'module' => 'gallery',
                'description' => 'Updated gallery ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function delete(int $id, array $post): array {
        if (user_is_editor()) {
            return ['success' => false, 'message' => 'Editor not allowed to delete'];
        }
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $res = $this->gallery->delete($id);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'delete',
                'module' => 'gallery',
                'description' => 'Deleted gallery ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }
}
