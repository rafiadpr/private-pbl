<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class News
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
            'p_slug' => $data['slug'] ?? null,
            'p_content' => $data['content'] ?? '',
            'p_author_id' => $data['author_id'] ?? null,
            'p_status' => $data['status'] ?? 'draft',
            'p_cover_image' => $data['cover_image'] ?? null,
            'p_published_at' => $data['published_at'] ?? null,
        ];
        $spResult = $this->callProcedure('sp_add_news', $spParams);
        if ($spResult['success']) {
            return $spResult;
        }
        try {
            $sql = "INSERT INTO news (title, slug, content, author_id, status, cover_image, published_at, created_at, updated_at)
                    VALUES (:title, :slug, :content, :author_id, :status, :cover_image, :published_at, NOW(), NOW())
                    RETURNING id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':title' => $data['title'] ?? '',
                ':slug' => $data['slug'] ?? null,
                ':content' => $data['content'] ?? '',
                ':author_id' => $data['author_id'] ?? null,
                ':status' => $data['status'] ?? 'draft',
                ':cover_image' => $data['cover_image'] ?? null,
                ':published_at' => $data['published_at'] ?? null,
            ]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row, 'message' => 'News created'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to create news'];
        }
    }

    public function update(int $id, array $data): array
    {
        $data = $this->sanitize($data);
        $spParams = [
            'p_id' => $id,
            'p_title' => $data['title'] ?? null,
            'p_slug' => $data['slug'] ?? null,
            'p_content' => $data['content'] ?? null,
            'p_status' => $data['status'] ?? null,
            'p_cover_image' => $data['cover_image'] ?? null,
            'p_published_at' => $data['published_at'] ?? null,
        ];
        $spResult = $this->callProcedure('sp_update_news', $spParams);
        if ($spResult['success']) {
            return $spResult;
        }
        try {
            $sql = "UPDATE news SET
                        title = COALESCE(:title, title),
                        slug = COALESCE(:slug, slug),
                        content = COALESCE(:content, content),
                        status = COALESCE(:status, status),
                        cover_image = COALESCE(:cover_image, cover_image),
                        published_at = COALESCE(:published_at, published_at),
                        updated_at = NOW()
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $id,
                ':title' => $data['title'] ?? null,
                ':slug' => $data['slug'] ?? null,
                ':content' => $data['content'] ?? null,
                ':status' => $data['status'] ?? null,
                ':cover_image' => $data['cover_image'] ?? null,
                ':published_at' => $data['published_at'] ?? null,
            ]);
            return ['success' => true, 'message' => 'News updated'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to update news'];
        }
    }

    public function delete(int $id): array
    {
        $spResult = $this->callProcedure('sp_delete_news', ['p_id' => $id]);
        if ($spResult['success']) {
            return $spResult;
        }
        try {
            $stmt = $this->db->prepare("DELETE FROM news WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['success' => true, 'message' => 'News deleted'];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'message' => 'Failed to delete news'];
        }
    }

    public function getById(int $id): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM news WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            return ['success' => true, 'data' => $row];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getAll(int $limit = 100, int $offset = 0, ?string $search = null, ?string $status = null): array
    {
        try {
            $sql = "SELECT * FROM news";
            $params = [];
            $clauses = [];
            if ($search) {
                $clauses[] = "(title ILIKE :s OR content ILIKE :s)";
                $params[':s'] = '%' . $search . '%';
            }
            if ($status) {
                $clauses[] = "status = :status";
                $params[':status'] = $status;
            }
            if ($clauses) {
                $sql .= " WHERE " . implode(" AND ", $clauses);
            }
            $sql .= " ORDER BY published_at DESC NULLS LAST, id DESC LIMIT :limit OFFSET :offset";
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

    public function search(string $query, int $limit = 50): array
    {
        $spResult = $this->callProcedure('sp_search_news', ['p_query' => $query, 'p_limit' => $limit]);
        if ($spResult['success'] && isset($spResult['data'])) {
            return $spResult;
        }
        try {
            $stmt = $this->db->prepare("SELECT id, title, slug, published_at FROM news WHERE title ILIKE :q OR content ILIKE :q ORDER BY published_at DESC NULLS LAST LIMIT :limit");
            $stmt->bindValue(':q', '%' . $query . '%');
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getLatestFromView(int $limit = 10): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM v_latest_news ORDER BY published_at DESC NULLS LAST LIMIT :limit");
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getNewsStats(): array
    {
        try {
            $stmt = $this->db->query("SELECT * FROM mv_news_stats");
            $rows = $stmt->fetchAll();
            return ['success' => true, 'data' => $rows];
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

?>