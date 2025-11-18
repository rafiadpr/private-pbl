<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class User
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
            $sql = "INSERT INTO users (name, email, password_hash, role, is_active, created_at, updated_at)
                    VALUES (:name, :email, :password_hash, :role, :is_active, NOW(), NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':name' => $data['name'] ?? '',
                ':email' => $data['email'] ?? '',
                ':password_hash' => $data['password_hash'] ?? '',
                ':role' => $data['role'] ?? 'editor',
                ':is_active' => isset($data['is_active']) ? (bool)$data['is_active'] : true,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'User created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create user'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE users SET 
                        name = COALESCE(:name, name),
                        email = COALESCE(:email, email),
                        password_hash = COALESCE(:password_hash, password_hash),
                        role = COALESCE(:role, role),
                        is_active = COALESCE(:is_active, is_active),
                        updated_at = NOW()
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':name' => $data['name'] ?? null,
                ':email' => $data['email'] ?? null,
                ':password_hash' => $data['password_hash'] ?? null,
                ':role' => $data['role'] ?? null,
                ':is_active' => isset($data['is_active']) ? (bool)$data['is_active'] : null,
            ]);
            return ['success' => true, 'message' => 'User updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update user'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'User deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete user'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT id, name, email, role, is_active, created_at, updated_at FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function findByEmail(string $email): array
    {
        try {
            $stmt = $this->db->prepare("SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getAll(int $limit = 100, int $offset = 0, ?string $search = null): array
    {
        try {
            $sql = "SELECT id, name, email, role, is_active, created_at, updated_at
                    FROM users";
            $params = [];
            if ($search) {
                $sql .= " WHERE name ILIKE :s OR email ILIKE :s";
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