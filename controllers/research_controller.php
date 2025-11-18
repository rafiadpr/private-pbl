<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Research.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class ResearchController {
    private Research $research;
    private ActivityLog $logger;

    public function __construct() {
        $this->research = new Research();
        $this->logger = new ActivityLog();
    }

    public function index(array $query = []): array {
        enforce_role_permissions('research', 'read');
        $limit = isset($query['limit']) ? (int)$query['limit'] : 100;
        $offset = isset($query['offset']) ? (int)$query['offset'] : 0;
        return $this->research->getAll($limit, $offset, $query['search'] ?? null);
    }

    public function detail(int $id): array {
        enforce_role_permissions('research', 'read');
        return $this->research->getById($id);
    }

    public function store(array $post, array $files = []): array {
        enforce_role_permissions('research', 'create');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? '',
            'summary' => $post['summary'] ?? '',
            'team' => $post['team'] ?? null,
            'start_year' => $post['start_year'] ?? null,
            'end_year' => $post['end_year'] ?? null,
            'status' => $post['status'] ?? 'ongoing',
            'document_url' => $post['document_url'] ?? null,
        ]);
        if (isset($files['document'])) {
            $upload = handle_upload($files['document'], __DIR__ . '/../uploads', ['application/pdf'], 10_000_000);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['document_url'] = $upload['path'];
        }
        $res = $this->research->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'create',
                'module' => 'research',
                'description' => 'Added research: ' . ($data['title'] ?? ''),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function update(int $id, array $post, array $files = []): array {
        enforce_role_permissions('research', 'update');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? null,
            'summary' => $post['summary'] ?? null,
            'team' => $post['team'] ?? null,
            'start_year' => $post['start_year'] ?? null,
            'end_year' => $post['end_year'] ?? null,
            'status' => $post['status'] ?? null,
            'document_url' => $post['document_url'] ?? null,
        ]);
        if (isset($files['document'])) {
            $upload = handle_upload($files['document'], __DIR__ . '/../uploads', ['application/pdf'], 10_000_000);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['document_url'] = $upload['path'];
        }
        $res = $this->research->update($id, $data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'update',
                'module' => 'research',
                'description' => 'Updated research ID ' . $id,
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
        $res = $this->research->delete($id);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'delete',
                'module' => 'research',
                'description' => 'Deleted research ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }
}