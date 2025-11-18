<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Settings
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    protected function sanitize(array $data): array
    {
        foreach ($data as $k => $v) {
            if (is_string($v)) {
                $data[$k] = trim($v);
            }
        }
        return $data;
    }

    public function create(array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "INSERT INTO page_settings (site_title, homepage_title, homepage_subtitle, theme, logo_path, contact_email, contact_phone, created_at, updated_at)
                    VALUES (:site_title, :homepage_title, :homepage_subtitle, :theme, :logo_path, :contact_email, :contact_phone, NOW(), NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':site_title' => $data['site_title'] ?? 'Laboratory Portal',
                ':homepage_title' => $data['homepage_title'] ?? null,
                ':homepage_subtitle' => $data['homepage_subtitle'] ?? null,
                ':theme' => $data['theme'] ?? 'light',
                ':logo_path' => $data['logo_path'] ?? null,
                ':contact_email' => $data['contact_email'] ?? null,
                ':contact_phone' => $data['contact_phone'] ?? null,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Settings created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create settings'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE page_settings SET
                        site_title = COALESCE(:site_title, site_title),
                        homepage_title = COALESCE(:homepage_title, homepage_title),
                        homepage_subtitle = COALESCE(:homepage_subtitle, homepage_subtitle),
                        theme = COALESCE(:theme, theme),
                        logo_path = COALESCE(:logo_path, logo_path),
                        contact_email = COALESCE(:contact_email, contact_email),
                        contact_phone = COALESCE(:contact_phone, contact_phone),
                        updated_at = NOW()
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':site_title' => $data['site_title'] ?? null,
                ':homepage_title' => $data['homepage_title'] ?? null,
                ':homepage_subtitle' => $data['homepage_subtitle'] ?? null,
                ':theme' => $data['theme'] ?? null,
                ':logo_path' => $data['logo_path'] ?? null,
                ':contact_email' => $data['contact_email'] ?? null,
                ':contact_phone' => $data['contact_phone'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Settings updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update settings'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM page_settings WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Settings deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete settings'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM page_settings WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getAll(): array
    {
        try {
            $stmt = $this->db->query("SELECT * FROM page_settings ORDER BY id DESC");
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function refreshDashboard(): array
    {
        try {
            // Prefer CALL, fallback to SELECT for function-style procedures
            $this->db->exec("CALL sp_refresh_dashboard()");
            return ['success' => true, 'message' => 'Dashboard refreshed'];
        } catch (Throwable $e) {
            try {
                $this->db->query("SELECT sp_refresh_dashboard()");
                return ['success' => true, 'message' => 'Dashboard refreshed'];
            } catch (Throwable $e2) {
                return ['success' => false, 'error' => $e2->getMessage(), 'message' => 'Failed to refresh dashboard'];
            }
        }
    }

    public function refreshAllViews(): array
    {
        try {
            $this->db->exec("CALL sp_refresh_all_views()");
            return ['success' => true, 'message' => 'All views refreshed'];
        } catch (Throwable $e) {
            try {
                $this->db->query("SELECT sp_refresh_all_views()");
                return ['success' => true, 'message' => 'All views refreshed'];
            } catch (Throwable $e2) {
                return ['success' => false, 'error' => $e2->getMessage(), 'message' => 'Failed to refresh all views'];
            }
        }
    }
}

?>