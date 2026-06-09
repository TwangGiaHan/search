<?php
/**
 * SearchService
 * Orchestrates the HS Code search pipeline:
 * 1. Preprocess & normalize user query
 * 2. Run SQL search via HscodeModel
 * 3. Post-process & annotate results
 */
class SearchService
{
    private HscodeModel $model;
    private array $config;

    public function __construct()
    {
        $this->model  = new HscodeModel();
        $this->config = require ROOT_PATH . '/config/app.php';
    }

    /**
     * Main entry point for SQL-based HS Code search.
     *
     * @param string $query    User's description input
     * @return array           Processed results with score metadata
     */
    public function search(string $query): array
    {
        // 1. Normalize query
        $normalized = $this->normalizeQuery($query);

        // 2. Run model search
        $limit   = $this->config['search']['max_results'];
        $raw     = $this->model->search($normalized, $limit);

        if (empty($raw)) {
            return [
                'results'    => [],
                'total'      => 0,
                'query'      => $query,
                'normalized' => $normalized,
                'source'     => 'sql',
            ];
        }

        // 3. Post-process: clamp scores, add badge labels
        $results = array_map([$this, 'processRow'], $raw);

        // 4. Filter below minimum score threshold
        $minScore = $this->config['search']['min_score'] * 100;
        $results  = array_filter($results, fn($r) => $r['score'] >= $minScore);
        $results  = array_values($results);

        return [
            'results'    => $results,
            'total'      => count($results),
            'query'      => $query,
            'normalized' => $normalized,
            'source'     => 'sql',
        ];
    }

    /**
     * Normalize and clean user query:
     * - Lowercase, trim extra spaces
     * - Remove special characters
     * - Limit length
     */
    private function normalizeQuery(string $query): string
    {
        $q = strtolower(trim($query));
        $q = preg_replace('/\s+/', ' ', $q);           // collapse whitespace
        $q = preg_replace('/[^\w\s\-\/\(\)\.]/u', '', $q); // keep alphanumeric + common symbols
        $q = substr($q, 0, 300);                       // max 300 chars
        return $q;
    }

    /**
     * Post-process a single result row.
     * Adds score badge, clamped score, highlight hints.
     */
    private function processRow(array $row): array
    {
        $score = (float)($row['score'] ?? 0);
        $score = min(100.0, max(0.0, $score));

        // Determine confidence label
        if ($score >= 80) {
            $badge = ['label' => 'High Match', 'color' => 'green'];
        } elseif ($score >= 50) {
            $badge = ['label' => 'Moderate',   'color' => 'yellow'];
        } else {
            $badge = ['label' => 'Low Match',  'color' => 'red'];
        }

        return [
            'id'            => $row['id'],
            'hs_code'       => $row['hs_code'],
            'description'   => $row['description'],
            'base_uom'      => $row['base_uom'] ?? '',
            'material_type' => $row['material_type'] ?? '',
            'division'      => $row['division'] ?? '',
            'unit'          => $row['unit'] ?? '',
            'score'         => $score,
            'badge'         => $badge,
        ];
    }
}
