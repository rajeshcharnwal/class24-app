<?php
/**
 * OpenAPI spec – API_BASE_URL se server set hota hai
 * Query param ?base=URL se override bhi kar sakte ho
 */
header('Content-Type: application/json; charset=utf-8');

if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
    $baseUrl = defined('API_BASE_URL') ? API_BASE_URL : '';
} else {
    $baseUrl = '';
}
if (empty($baseUrl)) {
    $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
    $basePath = rtrim(dirname(dirname($scriptPath)), '/');
    $basePath = ($basePath === '' || $basePath === '.') ? '' : $basePath;
    $baseUrl = $scheme . '://' . $host . $basePath;
}
if (!empty($_GET['base'])) {
    $baseUrl = rtrim($_GET['base'], '/');
}

$spec = [
    'openapi' => '3.0.3',
    'info' => [
        'title' => 'Class24 APIS',
        'description' => 'NCERT books database - chapter links, PDF links, class, subject',
        'version' => '1.0.0'
    ],
    'servers' => [
        ['url' => $baseUrl . '/api', 'description' => 'API Base URL']
    ],
    'paths' => [
        '/ncert_books.php' => [
            'get' => [
                'summary' => 'List NCERT books / Get single book by ID',
                'operationId' => 'getNcertBooks',
                'parameters' => [
                    ['name' => 'id', 'in' => 'query', 'description' => 'Single book ID', 'required' => false, 'schema' => ['type' => 'integer']],
                    ['name' => 'class', 'in' => 'query', 'description' => 'Filter by class', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'class-12']],
                    ['name' => 'subject', 'in' => 'query', 'description' => 'Filter by subject', 'required' => false, 'schema' => ['type' => 'string']],
                    ['name' => 'limit', 'in' => 'query', 'description' => 'Rows per page (max 500)', 'required' => false, 'schema' => ['type' => 'integer', 'default' => 100, 'minimum' => 1, 'maximum' => 500]],
                    ['name' => 'offset', 'in' => 'query', 'description' => 'Pagination offset', 'required' => false, 'schema' => ['type' => 'integer', 'default' => 0, 'minimum' => 0]]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/BooksResponse']]]],
                    '404' => ['description' => 'Book not found', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/classes.php' => [
            'get' => [
                'summary' => 'List unique classes',
                'operationId' => 'getClasses',
                'responses' => ['200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ListResponse']]]]]
            ]
        ],
        '/subjects.php' => [
            'get' => [
                'summary' => 'List unique subjects',
                'operationId' => 'getSubjects',
                'parameters' => [
                    ['name' => 'class', 'in' => 'query', 'description' => 'Filter by class', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'class-12']]
                ],
                'responses' => ['200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ListResponse']]]]]
            ]
        ]
    ],
    'components' => [
        'schemas' => [
            'NcertBook' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'chapter_link' => ['type' => 'string', 'format' => 'uri'],
                    'pdf_link' => ['type' => 'string', 'format' => 'uri'],
                    'class' => ['type' => 'string'],
                    'subject' => ['type' => 'string'],
                    'chapter' => ['type' => 'string'],
                    'created_at' => ['type' => 'string', 'format' => 'date-time']
                ]
            ],
            'BooksResponse' => [
                'type' => 'object',
                'properties' => [
                    'success' => ['type' => 'boolean', 'example' => true],
                    'data' => ['oneOf' => [['type' => 'object'], ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/NcertBook']]]],
                    'total' => ['type' => 'integer'],
                    'limit' => ['type' => 'integer'],
                    'offset' => ['type' => 'integer']
                ]
            ],
            'ListResponse' => [
                'type' => 'object',
                'properties' => [
                    'success' => ['type' => 'boolean', 'example' => true],
                    'data' => ['type' => 'array', 'items' => ['type' => 'string']]
                ]
            ],
            'ErrorResponse' => [
                'type' => 'object',
                'properties' => [
                    'success' => ['type' => 'boolean', 'example' => false],
                    'error' => ['type' => 'string'],
                    'data' => ['type' => 'null']
                ]
            ]
        ]
    ]
];

echo json_encode($spec, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
