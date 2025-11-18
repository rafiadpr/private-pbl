<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Event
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

    protected function callProcedure(string $procName, array $params): array
    {
        $placeholders = [];
        foreach ($params as $key => $val) {
            $placeholders[] = ':' . $key;
        }
        $ph = implode(', ', $placeholders);
        try {
            $sql = "CALL {$procName}({$ph})";
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $val) {
                $stmt->bindValue(':' . $key, $val);
            }
            $stmt->execute();
            return ['success' => true, 'message' => "Procedure {$procName} executed"];
        } catch (Throwable $e) {
            try {
                $sql = "SELECT {$procName}({$ph}) AS result";
                $stmt = $this->db->prepare($sql);
                foreach ($params as $key => $val) {
                    $stmt->bindValue(':' . $key, $val);
                }
                $stmt->execute();
                $res = $stmt->fetch();
                return ['success' => true, 'data' => $res, 'message' => "Function {$procName} executed"];
            } catch (Throwable $ee) {
                return ['success' => false, 'error' => $ee->getMessage(), 'message' => "Failed to execute {$procName}"];
            }
        }
    }

    public function create(array $data): array
    {
        $data = $this->sanitize($data);
        $spParams = [
            'p_title' => $data['title'] ?? '',
            'p_description' => $data['description'] ?? '',
            'p_start_date' => $data['start_date'] ?? null,
            'p_end_date' => $data['end_date'] ?? null,
            'p_location' => $data['location'] ?? null,
            'p_created_by' => $data['created_by'] ?? null,
            'p_cover_image' => $data['cover_image'] ?? null,
            'p_status' => $data['status'] ?? 'draft',
        ];
        $spResult = $this->callProcedure('sp_add_event', $spParams);
        if ($spResult['success']) {
            return $spResult;
        }
        try {
            $sql = "INSERT INTO events (title, description, start_date, end_date, location, created_by, cover_image, status, created_at, updated_at)
                    VALUES (:title, :description, :start_date, :end_date, :location, :created_by, :cover_image, :status, NOW(), NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':title' => $data['title'] ?? '',
                ':description' => $data['description'] ?? '',
                ':start_date' => $data['start_date'] ?? null,
                ':end_date' => $data['end_date'] ?? null,
                ':location' => $data['location'] ?? null,
                ':created_by' => $data['created_by'] ?? null,
                ':cover_image' => $data['cover_image'] ?? null,
                ':status' => $data['status'] ?? 'draft',
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Event created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create event'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE events SET
                        title = COALESCE(:title, title),
                        description = COALESCE(:description, description),
                        start_date = COALESCE(:start_date, start_date),
                        end_date = COALESCE(:end_date, end_date),
                        location = COALESCE(:location, location),
                        cover_image = COALESCE(:cover_image, cover_image),
                        status = COALESCE(:status, status),
                        updated_at = NOW()
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':title' => $data['title'] ?? null,
                ':description' => $data['description'] ?? null,
                ':start_date' => $data['start_date'] ?? null,
                ':end_date' => $data['end_date'] ?? null,
                ':location' => $data['location'] ?? null,
                ':cover_image' => $data['cover_image'] ?? null,
                ':status' => $data['status'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Event updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update event'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM events WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Event deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete event'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM events WHERE id = :id");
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
            $sql = "SELECT * FROM events";
            $params = [];
            if ($search) {
                $sql .= " WHERE title ILIKE :s OR description ILIKE :s OR location ILIKE :s";
                $params[':s'] = '%' . $search . '%';
            }
            $sql .= " ORDER BY start_date ASC NULLS LAST, id DESC LIMIT :limit OFFSET :offset";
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

    public function getUpcomingEventsFromView(int $limit = 10): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM v_upcoming_events ORDER BY start_date ASC LIMIT :limit");
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

?>