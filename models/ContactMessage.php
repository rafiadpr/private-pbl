<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class ContactMessage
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
        $sp = $this->callProcedure('sp_add_contact_message', [
            'p_name' => $data['name'] ?? '',
            'p_email' => $data['email'] ?? '',
            'p_message' => $data['message'] ?? '',
        ]);
        if ($sp['success']) {
            return $sp;
        }
        try {
            $sql = "INSERT INTO contact_messages (name, email, message, created_at)
                    VALUES (:name, :email, :message, NOW()) RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':name' => $data['name'] ?? '',
                ':email' => $data['email'] ?? '',
                ':message' => $data['message'] ?? '',
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Message submitted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to submit message'];
        }
    }

    public function getAll(int $limit = 100, int $offset = 0): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM contact_messages ORDER BY id DESC LIMIT :limit OFFSET :offset");
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

?>