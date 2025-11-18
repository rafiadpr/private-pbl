<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class Publication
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
            $sql = "INSERT INTO publications (title, authors, year, journal, doi, pdf_url, created_at)
                    VALUES (:title, :authors, :year, :journal, :doi, :pdf_url, NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':title' => $data['title'] ?? '',
                ':authors' => $data['authors'] ?? '',
                ':year' => $data['year'] ?? null,
                ':journal' => $data['journal'] ?? null,
                ':doi' => $data['doi'] ?? null,
                ':pdf_url' => $data['pdf_url'] ?? null,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'Publication created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create publication'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        try {
            $sql = "UPDATE publications SET
                        title = COALESCE(:title, title),
                        authors = COALESCE(:authors, authors),
                        year = COALESCE(:year, year),
                        journal = COALESCE(:journal, journal),
                        doi = COALESCE(:doi, doi),
                        pdf_url = COALESCE(:pdf_url, pdf_url)
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':title' => $data['title'] ?? null,
                ':authors' => $data['authors'] ?? null,
                ':year' => $data['year'] ?? null,
                ':journal' => $data['journal'] ?? null,
                ':doi' => $data['doi'] ?? null,
                ':pdf_url' => $data['pdf_url'] ?? null,
            ]);
            return ['success' => true, 'message' => 'Publication updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update publication'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM publications WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'Publication deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete publication'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM publications WHERE id = :id");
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
            $sql = "SELECT * FROM publications";
            $params = [];
            if ($search) {
                $sql .= " WHERE title ILIKE :s OR authors ILIKE :s OR journal ILIKE :s OR doi ILIKE :s";
                $params[':s'] = '%' . $search . '%';
            }
            $sql .= " ORDER BY year DESC NULLS LAST, id DESC LIMIT :limit OFFSET :offset";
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

    public function getTrendsMaterialized(): array
    {
        try {
            $stmt = $this->db->query("SELECT * FROM mv_publication_trends");
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

?>