<?php
// ================================================================
// Application Configuration
// ================================================================
return [
    'name'    => 'HS Code Agent',
    'version' => '1.0.0',
    'debug'   => true,
    'base_url' => 'http://localhost/project-ss',

    // AI / RAG configuration (Qwen via Ollama or API)
    'ai' => [
        'provider'   => 'mock',           // 'mock' | 'openai' | 'ollama' | 'qwen_api'
        'model'      => 'qwen2.5:7b',
        'api_key'    => '',               // Fill in when using cloud API
        'api_url'    => 'http://localhost:11434/api/generate', // Ollama endpoint
        'max_tokens' => 1024,
        'temperature'=> 0.3,
    ],

    // RAG settings
    'rag' => [
        'chunk_size'    => 500,           // characters per chunk
        'top_k'         => 5,             // top N chunks to retrieve
        'document_path' => __DIR__ . '/../data/hscode_documents/',
    ],

    // Search settings
    'search' => [
        'max_results'      => 10,
        'min_score'        => 0.1,
        'fulltext_enabled' => true,       // false = fallback to LIKE
    ],
];
