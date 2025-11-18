<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class LabProfile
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
            $sql = "INSERT INTO lab_profile (lab_name, description, vision, mission, address, phone, email, website, logo_path, updated_at)
                    VALUES (:lab_name, :description, :vision, :mission, :address, :phone, :email, :website, :logo_path, NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':lab_name' => $data['lab_name'] ?? '',
                ':description' => $data['description'] ?? null,
                ':vision' => $data['vision'] ?? null,
                ':mission' => $data['mission'] ?? null,
                ':address' => $data['address'] ?? null,
                ':phone' => $data['phone'] ?? null,
                ':email' => $data['email'] ?? null,
                ':website' => $data['website'] ?? null,
                ':logo_path' => $data['logo_path'] ?? null,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Lab profile created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create lab profile'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE lab_profile SET
                        lab_name = COALESCE(:lab_name, lab_name),
                        description = COALESCE(:description, description),
                        vision = COALESCE(:vision, vision),
                        mission = COALESCE(:mission, mission),
                        address = COALESCE(:address, address),
                        phone = COALESCE(:phone, phone),
                        email = COALESCE(:email, email),
                        website = COALESCE(:website, website),
                        logo_path = COALESCE(:logo_path, logo_path),
                        updated_at = NOW()
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':lab_name' => $data['lab_name'] ?? null,
                ':description' => $data['description'] ?? null,
                ':vision' => $data['vision'] ?? null,
                ':mission' => $data['mission'] ?? null,
                ':address' => $data['address'] ?? null,
                ':phone' => $data['phone'] ?? null,
                ':email' => $data['email'] ?? null,
                ':website' => $data['website'] ?? null,
                ':logo_path' => $data['logo_path'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Lab profile updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update lab profile'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM lab_profile WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Lab profile deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete lab profile'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM lab_profile WHERE id = :id");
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
            $stmt = $this->db->query("SELECT * FROM lab_profile ORDER BY id DESC");
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getOverviewMaterialized(): array
    {
        try {
            $stmt = $this->db->query("SELECT * FROM mv_lab_overview");
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

?>