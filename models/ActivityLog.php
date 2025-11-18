<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class ActivityLog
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

    public function addLog(array $data): array
    {
        $data = $this->sanitize($data);
        try {
            // Prefer stored procedure sp_log_activity
            $stmt = $this->db->prepare("CALL sp_log_activity(:user_id, :action, :module, :description, :ip_address)");
            $stmt->execute([
                ':user_id' => $data['user_id'] ?? null,
                ':action' => $data['action'] ?? '',
                ':module' => $data['module'] ?? '',
                ':description' => $data['description'] ?? '',
                ':ip_address' => $data['ip_address'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Activity logged'];
        } catch (Throwable $e) {
            try {
                // Fallback to direct insert if procedure not available
                $sql = "INSERT INTO activity_logs (user_id, action, module, description, ip_address, created_at)
                        VALUES (:user_id, :action, :module, :description, :ip_address, NOW())";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    ':user_id' => $data['user_id'] ?? null,
                    ':action' => $data['action'] ?? '',
                    ':module' => $data['module'] ?? '',
                    ':description' => $data['description'] ?? '',
                    ':ip_address' => $data['ip_address'] ?? null,
                ]);
                return ['success' => true, 'message' => 'Activity logged'];
            } catch (Throwable $e2) {
                return ['success' => false, 'error' => $e2->getMessage(), 'message' => 'Failed to log activity'];
            }
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM activity_logs WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function list(int $limit = 100, int $offset = 0, ?int $userId = null, ?string $module = null): array
    {
        try {
            $sql = "SELECT al.*, u.name AS user_name, u.email AS user_email
                    FROM activity_logs al
                    LEFT JOIN users u ON u.id = al.user_id";
            $where = [];
            $params = [];
            if ($userId !== null) { $where[] = 'al.user_id = :uid'; $params[':uid'] = $userId; }
            if ($module) { $where[] = 'al.module = :mod'; $params[':mod'] = $module; }
            if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
            $sql .= " ORDER BY al.id DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
            $stmt->execute();
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM activity_logs WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Activity log deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete activity log'];
        }
    }
}

?>