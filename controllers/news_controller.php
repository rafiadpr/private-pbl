<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/News.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class NewsController {
    private News $news;
    private ActivityLog $logger;

    public function __construct() {
        $this->news = new News();
        $this->logger = new ActivityLog();
    }

    public function index(array $query = []): array {
        enforce_role_permissions('news', 'read');
        $search = $query['search'] ?? null;
        $status = $query['status'] ?? null;
        return $this->news->getAll(100, 0, $search, $status);
    }

    public function detail(int $id): array {
        enforce_role_permissions('news', 'read');
        return $this->news->getById($id);
    }

    public function store(array $post, array $files = []): array {
        enforce_role_permissions('news', 'create');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? '',
            'slug' => $post['slug'] ?? null,
            'content' => $post['content'] ?? '',
            'author_id' => $post['author_id'] ?? null,
            'status' => $post['status'] ?? 'draft',
            'published_at' => $post['published_at'] ?? null,
        ]);
        if (isset($files['cover_image'])) {
            $upload = handle_upload($files['cover_image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['cover_image'] = $upload['path'];
        }
        $res = $this->news->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'create',
                'module' => 'news',
                'description' => 'Created news: ' . ($data['title'] ?? ''),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function update(int $id, array $post, array $files = []): array {
        enforce_role_permissions('news', 'update');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? null,
            'slug' => $post['slug'] ?? null,
            'content' => $post['content'] ?? null,
            'status' => $post['status'] ?? null,
            'published_at' => $post['published_at'] ?? null,
        ]);
        if (isset($files['cover_image'])) {
            $upload = handle_upload($files['cover_image']);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['cover_image'] = $upload['path'];
        }
        $res = $this->news->update($id, $data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'update',
                'module' => 'news',
                'description' => 'Updated news ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function delete(int $id, array $post): array {
        // Editors cannot delete
        if (user_is_editor()) {
            return ['success' => false, 'message' => 'Editor not allowed to delete'];
        }
        require_admin();
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $res = $this->news->delete($id);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'delete',
                'module' => 'news',
                'description' => 'Deleted news ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function search(string $keyword, int $limit = 50): array {
        enforce_role_permissions('news', 'read');
        return $this->news->search($keyword, $limit);
    }
}
