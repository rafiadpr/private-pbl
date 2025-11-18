<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class PublicationsController {
    private Publication $pubs;
    private ActivityLog $logger;

    public function __construct() {
        $this->pubs = new Publication();
        $this->logger = new ActivityLog();
    }

    public function index(array $query = []): array {
        enforce_role_permissions('publications', 'read');
        $search = $query['search'] ?? null;
        return $this->pubs->getAll(100, 0, $search);
    }

    public function detail(int $id): array {
        enforce_role_permissions('publications', 'read');
        return $this->pubs->getById($id);
    }

    public function store(array $post, array $files = []): array {
        enforce_role_permissions('publications', 'create');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? '',
            'authors' => $post['authors'] ?? '',
            'year' => $post['year'] ?? null,
            'journal' => $post['journal'] ?? null,
            'doi' => $post['doi'] ?? null,
            'pdf_url' => $post['pdf_url'] ?? null,
        ]);
        // Optional upload for PDF (non-image), extend allowed types
        if (isset($files['pdf'])) {
            $upload = handle_upload($files['pdf'], __DIR__ . '/../uploads', ['application/pdf'], 10_000_000);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['pdf_url'] = $upload['path'];
        }
        $res = $this->pubs->create($data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'create',
                'module' => 'publications',
                'description' => 'Added publication: ' . ($data['title'] ?? ''),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }

    public function update(int $id, array $post, array $files = []): array {
        enforce_role_permissions('publications', 'update');
        if (!csrf_validate($post['csrf_token'] ?? null)) {
            return ['success' => false, 'message' => 'Invalid CSRF token'];
        }
        $data = sanitize_array([
            'title' => $post['title'] ?? null,
            'authors' => $post['authors'] ?? null,
            'year' => $post['year'] ?? null,
            'journal' => $post['journal'] ?? null,
            'doi' => $post['doi'] ?? null,
            'pdf_url' => $post['pdf_url'] ?? null,
        ]);
        if (isset($files['pdf'])) {
            $upload = handle_upload($files['pdf'], __DIR__ . '/../uploads', ['application/pdf'], 10_000_000);
            if (!$upload['success']) return ['success' => false, 'message' => $upload['error']];
            $data['pdf_url'] = $upload['path'];
        }
        $res = $this->pubs->update($id, $data);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'update',
                'module' => 'publications',
                'description' => 'Updated publication ID ' . $id,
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
        $res = $this->pubs->delete($id);
        if ($res['success']) {
            $this->logger->addLog([
                'user_id' => current_user()['id'] ?? null,
                'action' => 'delete',
                'module' => 'publications',
                'description' => 'Deleted publication ID ' . $id,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        }
        return $res;
    }
}
