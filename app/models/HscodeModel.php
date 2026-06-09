<?php
/**
 * HscodeModel
 * Handles all database queries related to HS Code lookup.
 *
 * Table: hs_codes
 * Columns: id, hs_code, description, base_uom, material_type, division, unit
 */
class HscodeModel
{
    private Database $db;
    private array $config;

    public function __construct()
    {
        $this->db     = Database::getInstance();
        $this->config = require ROOT_PATH . '/config/app.php';
    }

    // ----------------------------------------------------------------
    // FULLTEXT Search (primary)
    // Uses MySQL MATCH...AGAINST for relevance scoring.
    // Score is returned as a 0-100 percentage.
    // ----------------------------------------------------------------
    public function fulltextSearch(string $query, int $limit = 10): array
    {
        $sql = "
            SELECT
                id,
                hs_code,
                description,
                base_uom,
                material_type,
                division,
                unit,
                ROUND(
                    (MATCH(description) AGAINST (:query IN NATURAL LANGUAGE MODE) /
                    (SELECT MAX(MATCH(description) AGAINST (:query2 IN NATURAL LANGUAGE MODE))
                     FROM hs_codes
                     WHERE MATCH(description) AGAINST (:query3 IN NATURAL LANGUAGE MODE) > 0
                    )) * 100, 1
                ) AS score
            FROM hs_codes
            WHERE MATCH(description) AGAINST (:query4 IN NATURAL LANGUAGE MODE)
            HAVING score IS NOT NULL
            ORDER BY score DESC
            LIMIT :limit
        ";

        try {
            $pdo  = $this->db->getConnection();
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':query',  $query, PDO::PARAM_STR);
            $stmt->bindValue(':query2', $query, PDO::PARAM_STR);
            $stmt->bindValue(':query3', $query, PDO::PARAM_STR);
            $stmt->bindValue(':query4', $query, PDO::PARAM_STR);
            $stmt->bindValue(':limit',  $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Fallback to LIKE search on failure
            return $this->likeSearch($query, $limit);
        }
    }

    // ----------------------------------------------------------------
    // LIKE Search (fallback)
    // Used when FULLTEXT index is not available or returns no results.
    // Score is estimated by counting keyword matches.
    // ----------------------------------------------------------------
    public function likeSearch(string $query, int $limit = 10): array
    {
        // Split query into keywords
        $keywords = array_filter(explode(' ', trim($query)));
        if (empty($keywords)) {
            return [];
        }

        // Build LIKE conditions for each keyword
        $conditions = [];
        $params     = [];
        foreach ($keywords as $i => $kw) {
            $key          = ":kw{$i}";
            $conditions[] = "description LIKE {$key}";
            $params[$key] = "%{$kw}%";
        }

        $whereSql = implode(' OR ', $conditions);

        // Count matches for rough scoring
        $matchCases = [];
        foreach ($keywords as $i => $kw) {
            $key2          = ":mkw{$i}";
            $matchCases[]  = "(CASE WHEN description LIKE {$key2} THEN 1 ELSE 0 END)";
            $params[$key2] = "%{$kw}%";
        }
        $matchExpr = implode(' + ', $matchCases);
        $maxScore  = count($keywords);

        $sql = "
            SELECT
                id,
                hs_code,
                description,
                base_uom,
                material_type,
                division,
                unit,
                ROUND((({$matchExpr}) / {$maxScore}) * 100, 1) AS score
            FROM hs_codes
            WHERE {$whereSql}
            ORDER BY score DESC
            LIMIT :limit
        ";

        $params[':limit'] = $limit;

        $pdo  = $this->db->getConnection();
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            if ($key === ':limit') {
                $stmt->bindValue($key, $val, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $val, PDO::PARAM_STR);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ----------------------------------------------------------------
    // Unified search: tries FULLTEXT first, falls back to LIKE
    // ----------------------------------------------------------------
    public function search(string $query, int $limit = 10): array
    {
        if ($this->config['search']['fulltext_enabled']) {
            $results = $this->fulltextSearch($query, $limit);
            if (!empty($results)) {
                return $results;
            }
        }
        return $this->likeSearch($query, $limit);
    }

    // ----------------------------------------------------------------
    // Find by exact HS Code
    // ----------------------------------------------------------------
    public function findByHsCode(string $hsCode): ?array
    {
        return $this->db->queryOne(
            "SELECT * FROM hs_codes WHERE hs_code = :hs_code LIMIT 1",
            [':hs_code' => $hsCode]
        );
    }

    // ----------------------------------------------------------------
    // Pagination-ready search (used for batch imports, not UI)
    // ----------------------------------------------------------------
    public function searchPaginated(string $query, int $page = 1, int $perPage = 20): array
    {
        $offset  = ($page - 1) * $perPage;
        $results = $this->search($query, $offset + $perPage);
        return array_slice($results, $offset, $perPage);
    }
}
