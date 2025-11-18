<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class EventsController {
    private Event $events;
    private ActivityLog $logger;

    public function __construct() {
        $this->events = new Event();
        $this->logger = new ActivityLog();
    }

    public function index(array $query = []): array {
        enforce_role_permissions('events', 'read');
        $search = $query['search'] ?? null;
        return $this->events->getAll(100, 0, $search);
    }

    public function detail(int $id): array {
        enforce_role_permissions('events', 'read');
        return $this->events->getById($id);
    }

    public function store(array $post, array $files = []): array {
        enforce_role_permissions('events', 'create');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? '',
            'description' => $post['description'] ?? '',
            'start_date' => $post['start_date'] ?? null,
            'end_date' => $post['end_date'] ?? null,
            'location' => $post['location'] ?? null,
            'created_by' => current_user()['id'] ?? null,
            'status' => $post['status'] ?? 'draft',
        ]);
        if (isset($files['cover_image'])) {
            $upload = handle_upload($files['cover_image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['cover_image'] = $upload['path'];
        }
        $res = $this->events->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'create',
                'module' => 'events',
                'description' => 'Created event: ' . ($data['title'] ?? ''),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function update(int $id, array $post, array $files = []): array {
        enforce_role_permissions('events', 'update');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? null,
            'description' => $post['description'] ?? null,
            'start_date' => $post['start_date'] ?? null,
            'end_date' => $post['end_date'] ?? null,
            'location' => $post['location'] ?? null,
            'status' => $post['status'] ?? null,
        ]);
        if (isset($files['cover_image'])) {
            $upload = handle_upload($files['cover_image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['cover_image'] = $upload['path'];
        }
        $res = $this->events->update($id, $data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'update',
                'module' => 'events',
                'description' => 'Updated event ID ' . $id,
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
        $res = $this->events->delete($id);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'delete',
                'module' => 'events',
                'description' => 'Deleted event ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }
}
