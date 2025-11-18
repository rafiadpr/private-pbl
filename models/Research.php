<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Research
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
            $sql = "INSERT INTO research (title, summary, team, start_year, end_year, status, document_url, created_at)
                    VALUES (:title, :summary, :team, :start_year, :end_year, :status, :document_url, NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':title' => $data['title'] ?? '',
                ':summary' => $data['summary'] ?? '',
                ':team' => $data['team'] ?? null,
                ':start_year' => $data['start_year'] ?? null,
                ':end_year' => $data['end_year'] ?? null,
                ':status' => $data['status'] ?? 'ongoing',
                ':document_url' => $data['document_url'] ?? null,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Research created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create research'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE research SET
                        title = COALESCE(:title, title),
                        summary = COALESCE(:summary, summary),
                        team = COALESCE(:team, team),
                        start_year = COALESCE(:start_year, start_year),
                        end_year = COALESCE(:end_year, end_year),
                        status = COALESCE(:status, status),
                        document_url = COALESCE(:document_url, document_url)
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':title' => $data['title'] ?? null,
                ':summary' => $data['summary'] ?? null,
                ':team' => $data['team'] ?? null,
                ':start_year' => $data['start_year'] ?? null,
                ':end_year' => $data['end_year'] ?? null,
                ':status' => $data['status'] ?? null,
                ':document_url' => $data['document_url'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Research updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update research'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM research WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Research deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete research'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM research WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getAll(int $limit = 100, int $offset = 0, ?string $search = null): array
    {
        try {
            $sql = "SELECT * FROM research";
            $params = [];
            if ($search) {
                $sql .= " WHERE title ILIKE :s OR summary ILIKE :s OR team ILIKE :s";
                $params[':s'] = '%' . $search . '%';
            }
            $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            foreach ($params as $k => $v) {
                $stmt->bindValue($k, $v);
            }
            $stmt->execute();
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getLabTeamView(): array
    {
        try {
            $stmt = $this->db->query("SELECT * FROM v_lab_team");
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

?>