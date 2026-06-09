<?php
/**
 * HscodeController
 * Handles all HS Code search interactions.
 *
 * Routes:
 *   GET  /hscode           → index()      – Search form page
 *   POST /hscode/search    → search()     – SQL search (returns JSON)
 *   POST /hscode/rag-search→ ragSearch()  – RAG search (returns JSON)
 */
class HscodeController
{
    private SearchService $searchService;
    private RagService    $ragService;

    public function __construct()
    {
        $this->searchService = new SearchService();
        $this->ragService    = new RagService();
    }

    // ----------------------------------------------------------------
    // GET /hscode – Render the search page
    // ----------------------------------------------------------------
    public function index(): void
    {
        $data = [
            'title'       => 'HS Code Lookup – HS Code Agent',
            'description' => 'Search for HS Codes by product description',
        ];
        $this->render('hscode/search', $data);
    }

    // ----------------------------------------------------------------
    // POST /hscode/search – SQL search (AJAX JSON endpoint)
    // ----------------------------------------------------------------
    public function search(): void
    {
        $this->requirePost();
        $this->setJsonHeader();

        $query = trim($_POST['query'] ?? '');

        if (empty($query)) {
            echo json_encode(['success' => false, 'message' => 'Please enter a product description.']);
            return;
        }

        if (strlen($query) < 2) {
            echo json_encode(['success' => false, 'message' => 'Query must be at least 2 characters.']);
            return;
        }

        try {
            $result = $this->searchService->search($query);
            echo json_encode([
                'success' => true,
                'data'    => $result,
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Search failed: ' . $e->getMessage(),
            ]);
        }
    }

    // ----------------------------------------------------------------
    // POST /hscode/rag-search – RAG document search (AJAX JSON endpoint)
    // ----------------------------------------------------------------
    public function ragSearch(): void
    {
        $this->requirePost();
        $this->setJsonHeader();

        $query = trim($_POST['query'] ?? '');

        if (empty($query)) {
            echo json_encode(['success' => false, 'message' => 'Please enter a product description.']);
            return;
        }

        try {
            $result = $this->ragService->search($query);
            echo json_encode([
                'success' => true,
                'data'    => $result,
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'RAG search failed: ' . $e->getMessage(),
            ]);
        }
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------
    private function render(string $view, array $data = []): void
    {
        extract($data);
        $content = ROOT_PATH . "/app/views/{$view}.php";
        require ROOT_PATH . '/app/views/layouts/main.php';
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
            exit;
        }
    }

    private function setJsonHeader(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
    }
}
