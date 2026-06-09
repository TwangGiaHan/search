<?php
/**
 * RagService
 * Retrieval-Augmented Generation pipeline for HS Code lookup
 * using bilingual PDF documents as the knowledge base.
 *
 * Flow:
 *   1. Load & chunk document text from data/hscode_documents/
 *   2. Score chunks via keyword relevance (TF-IDF style)
 *   3. Build prompt with top-k context chunks
 *   4. Call AI API (Qwen / mock) and parse response
 */
class RagService
{
    private array $config;
    private string $docPath;

    public function __construct()
    {
        $this->config  = require ROOT_PATH . '/config/app.php';
        $this->docPath = $this->config['rag']['document_path'];
    }

    // ----------------------------------------------------------------
    // Public: run full RAG pipeline
    // ----------------------------------------------------------------
    public function search(string $query): array
    {
        // 1. Load documents
        $docs = $this->loadDocuments();

        if (empty($docs)) {
            // No documents uploaded yet → return informative mock
            return $this->mockResponse($query);
        }

        // 2. Chunk documents
        $chunks = $this->chunkDocuments($docs);

        // 3. Retrieve top-k relevant chunks
        $topChunks = $this->retrieveTopK($query, $chunks);

        // 4. Build prompt and call AI
        $prompt   = $this->buildPrompt($query, $topChunks);
        $response = $this->callAI($prompt);

        return [
            'success'     => true,
            'source'      => 'rag',
            'query'       => $query,
            'suggestions' => $response['suggestions'] ?? [],
            'reasoning'   => $response['reasoning']   ?? '',
            'chunks_used' => count($topChunks),
        ];
    }

    // ----------------------------------------------------------------
    // Load all .txt files from the documents folder
    // (PDFs should be pre-converted to .txt via pdftotext or similar)
    // ----------------------------------------------------------------
    private function loadDocuments(): array
    {
        $docs = [];
        if (!is_dir($this->docPath)) {
            return $docs;
        }

        foreach (glob($this->docPath . '*.txt') as $file) {
            $docs[] = [
                'filename' => basename($file),
                'content'  => file_get_contents($file),
            ];
        }
        return $docs;
    }

    // ----------------------------------------------------------------
    // Split document content into chunks of ~N characters
    // Tries to break at sentence boundaries.
    // ----------------------------------------------------------------
    private function chunkDocuments(array $docs): array
    {
        $chunkSize = $this->config['rag']['chunk_size'];
        $chunks    = [];

        foreach ($docs as $doc) {
            $text      = $doc['content'];
            $sentences = preg_split('/(?<=[.!?])\s+/', $text);
            $buffer    = '';

            foreach ($sentences as $sentence) {
                if (strlen($buffer) + strlen($sentence) > $chunkSize && $buffer !== '') {
                    $chunks[] = [
                        'text'   => trim($buffer),
                        'source' => $doc['filename'],
                    ];
                    $buffer = '';
                }
                $buffer .= ' ' . $sentence;
            }

            if (trim($buffer) !== '') {
                $chunks[] = [
                    'text'   => trim($buffer),
                    'source' => $doc['filename'],
                ];
            }
        }

        return $chunks;
    }

    // ----------------------------------------------------------------
    // Simple TF-IDF-style scoring: count keyword overlap
    // Returns top-k chunks sorted by relevance score
    // ----------------------------------------------------------------
    private function retrieveTopK(string $query, array $chunks): array
    {
        $topK     = $this->config['rag']['top_k'];
        $keywords = array_filter(explode(' ', strtolower(trim($query))));

        $scored = array_map(function ($chunk) use ($keywords) {
            $text  = strtolower($chunk['text']);
            $score = 0;
            foreach ($keywords as $kw) {
                $score += substr_count($text, $kw);
            }
            return array_merge($chunk, ['relevance' => $score]);
        }, $chunks);

        usort($scored, fn($a, $b) => $b['relevance'] <=> $a['relevance']);
        return array_slice($scored, 0, $topK);
    }

    // ----------------------------------------------------------------
    // Build the prompt for the AI model
    // ----------------------------------------------------------------
    private function buildPrompt(string $query, array $chunks): string
    {
        $context = '';
        foreach ($chunks as $i => $chunk) {
            $context .= sprintf("\n[Context %d from %s]:\n%s\n", $i + 1, $chunk['source'], $chunk['text']);
        }

        return <<<PROMPT
You are an expert in international trade and HS Code classification.
Using the following excerpts from the official HS Code explanatory notes, suggest the most appropriate HS Codes for the described product.

Product Description: "{$query}"

{$context}

Instructions:
- Suggest up to 3 HS Codes with their descriptions and confidence percentage.
- Provide a brief reasoning for each suggestion.
- Format your response as JSON with the following structure:
{
  "suggestions": [
    {
      "hs_code": "XXXX.XX",
      "description": "...",
      "confidence": 85,
      "reasoning": "..."
    }
  ],
  "reasoning": "Overall classification rationale..."
}
PROMPT;
    }

    // ----------------------------------------------------------------
    // Call AI API – currently routes to mock for development
    // ----------------------------------------------------------------
    private function callAI(string $prompt): array
    {
        $provider = $this->config['ai']['provider'];

        return match ($provider) {
            'ollama'   => $this->callOllama($prompt),
            'qwen_api' => $this->callQwenApi($prompt),
            default    => $this->parseMockResponse($prompt),
        };
    }

    // ----------------------------------------------------------------
    // Mock response for development (no API key needed)
    // ----------------------------------------------------------------
    private function parseMockResponse(string $prompt): array
    {
        // Extract query from prompt for demo purposes
        preg_match('/Product Description: "([^"]+)"/', $prompt, $m);
        $query = $m[1] ?? 'unknown product';

        return [
            'suggestions' => [
                [
                    'hs_code'     => '8471.30',
                    'description' => 'Portable digital automatic data processing machines (Demo)',
                    'confidence'  => 78,
                    'reasoning'   => "Based on the description \"{$query}\", this code appears relevant (mock result).",
                ],
                [
                    'hs_code'     => '8517.62',
                    'description' => 'Machines for the reception, conversion and transmission of voice (Demo)',
                    'confidence'  => 55,
                    'reasoning'   => 'Alternative classification based on communication features (mock result).',
                ],
            ],
            'reasoning' => 'This is a mock AI response. Upload HS Code explanatory documents and configure a real AI provider for accurate suggestions.',
        ];
    }

    // ----------------------------------------------------------------
    // Ollama local API call (when provider = 'ollama')
    // ----------------------------------------------------------------
    private function callOllama(string $prompt): array
    {
        $url     = $this->config['ai']['api_url'];
        $model   = $this->config['ai']['model'];
        $payload = json_encode([
            'model'  => $model,
            'prompt' => $prompt,
            'stream' => false,
            'options'=> ['temperature' => $this->config['ai']['temperature']],
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 60,
        ]);

        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$raw) {
            return $this->parseMockResponse($prompt);
        }

        $data = json_decode($raw, true);
        $text = $data['response'] ?? '';

        return $this->parseJsonFromText($text, $prompt);
    }

    // ----------------------------------------------------------------
    // Qwen Cloud API call
    // ----------------------------------------------------------------
    private function callQwenApi(string $prompt): array
    {
        $apiKey = $this->config['ai']['api_key'];
        $url    = 'https://dashscope.aliyuncs.com/api/v1/services/aigc/text-generation/generation';

        $payload = json_encode([
            'model' => 'qwen-max',
            'input' => ['prompt' => $prompt],
            'parameters' => ['result_format' => 'message'],
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                "Authorization: Bearer {$apiKey}",
            ],
            CURLOPT_TIMEOUT => 60,
        ]);

        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$raw) {
            return $this->parseMockResponse($prompt);
        }

        $data = json_decode($raw, true);
        $text = $data['output']['text'] ?? '';

        return $this->parseJsonFromText($text, $prompt);
    }

    // ----------------------------------------------------------------
    // Parse JSON from AI text response (robust extraction)
    // ----------------------------------------------------------------
    private function parseJsonFromText(string $text, string $prompt): array
    {
        preg_match('/\{.*\}/s', $text, $matches);
        if (!empty($matches[0])) {
            $decoded = json_decode($matches[0], true);
            if ($decoded && isset($decoded['suggestions'])) {
                return $decoded;
            }
        }
        return $this->parseMockResponse($prompt);
    }

    // ----------------------------------------------------------------
    // No-document mock response
    // ----------------------------------------------------------------
    private function mockResponse(string $query): array
    {
        return [
            'success'     => false,
            'source'      => 'rag',
            'query'       => $query,
            'suggestions' => [],
            'reasoning'   => 'No HS Code documents found. Please upload bilingual PDF documents to data/hscode_documents/ (converted to .txt format).',
            'chunks_used' => 0,
        ];
    }
}
