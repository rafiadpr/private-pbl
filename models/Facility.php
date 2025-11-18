<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Facility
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
            $sql = "INSERT INTO facilities (name, description, location, image_path, created_at)
                    VALUES (:name, :description, :location, :image_path, NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':name' => $data['name'] ?? '',
                ':description' => $data['description'] ?? '',
                ':location' => $data['location'] ?? null,
                ':image_path' => $data['image_path'] ?? null,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Facility created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create facility'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE facilities SET
                        name = COALESCE(:name, name),
                        description = COALESCE(:description, description),
                        location = COALESCE(:location, location),
                        image_path = COALESCE(:image_path, image_path)
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':name' => $data['name'] ?? null,
                ':description' => $data['description'] ?? null,
                ':location' => $data['location'] ?? null,
                ':image_path' => $data['image_path'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Facility updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update facility'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM facilities WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Facility deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete facility'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM facilities WHERE id = :id");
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
            $sql = "SELECT * FROM facilities";
            $params = [];
            if ($search) {
                $sql .= " WHERE name ILIKE :s OR description ILIKE :s OR location ILIKE :s";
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
}

?>