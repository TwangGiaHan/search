<?php
// ================================================================
// Route Table
// Format: 'METHOD /path' => ['Controller', 'method']
// ================================================================
return [
    'GET /'                  => ['HomeController', 'index'],
    'GET /hscode'            => ['HscodeController', 'index'],
    'POST /hscode/search'    => ['HscodeController', 'search'],
    'POST /hscode/rag-search'=> ['HscodeController', 'ragSearch'],
];
