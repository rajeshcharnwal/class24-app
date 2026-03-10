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
        'description' => 'NCERT books, CBSE Sample Papers, Important Questions, Revision Notes & Lab Manuals database',
        'version' => '1.4.0'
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
        ],
        '/cbse_classes.php' => [
            'get' => [
                'summary' => 'List CBSE classes',
                'operationId' => 'getCbseClasses',
                'tags' => ['CBSE Sample Papers'],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/CbseClass']]
                        ]
                    ]]]]
                ]
            ]
        ],
        '/cbse_subjects.php' => [
            'get' => [
                'summary' => 'List subjects for a CBSE class',
                'operationId' => 'getCbseSubjects',
                'tags' => ['CBSE Sample Papers'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Class name (e.g. CBSE Sample Papers for Class 6)', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'CBSE Sample Papers for Class 6']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/CbseSubject']]
                        ]
                    ]]]],
                    '400' => ['description' => 'Missing class_name parameter', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/cbse_papers.php' => [
            'get' => [
                'summary' => 'List CBSE sample papers for a class (optionally filtered by subject)',
                'operationId' => 'getCbsePapers',
                'tags' => ['CBSE Sample Papers'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Class name (required)', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'CBSE Sample Papers for Class 6']],
                    ['name' => 'subject_name', 'in' => 'query', 'description' => 'Subject name (optional filter)', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'CBSE Sample Papers Class 6 Hindi']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/CbsePaper']]
                        ]
                    ]]]],
                    '400' => ['description' => 'Missing class_name parameter', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/cbse_iq_classes.php' => [
            'get' => [
                'summary' => 'List classes for CBSE Important Questions',
                'operationId' => 'getCbseIqClasses',
                'tags' => ['CBSE Important Questions'],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/IqClass']]
                        ]
                    ]]]]
                ]
            ]
        ],
        '/cbse_iq_subjects.php' => [
            'get' => [
                'summary' => 'List subjects for a class (Important Questions)',
                'operationId' => 'getCbseIqSubjects',
                'tags' => ['CBSE Important Questions'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Class name (e.g. Important Questions for Class 6)', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'Important Questions for Class 6']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/IqSubject']]
                        ]
                    ]]]],
                    '400' => ['description' => 'Missing class_name parameter', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/cbse_iq_chapters.php' => [
            'get' => [
                'summary' => 'List chapters with PDF (Important Questions, optionally filtered by subject)',
                'operationId' => 'getCbseIqChapters',
                'tags' => ['CBSE Important Questions'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Class name (required)', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'Important Questions for Class 6']],
                    ['name' => 'subject_name', 'in' => 'query', 'description' => 'Subject name (optional filter)', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'CBSE Class 6 Social Science Important Questions']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/IqChapter']]
                        ]
                    ]]]],
                    '400' => ['description' => 'Missing class_name parameter', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/revision_classes.php' => [
            'get' => [
                'summary' => 'List classes for Revision Notes',
                'operationId' => 'getRevisionClasses',
                'tags' => ['Revision Notes'],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/RevisionClass']]
                        ]
                    ]]]]
                ]
            ]
        ],
        '/revision_subjects.php' => [
            'get' => [
                'summary' => 'List subjects for a class (Revision Notes)',
                'operationId' => 'getRevisionSubjects',
                'tags' => ['Revision Notes'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Class name (e.g. CBSE Class 12 Revision Notes)', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'CBSE Class 12 Revision Notes']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/RevisionSubject']]
                        ]
                    ]]]],
                    '400' => ['description' => 'Missing class_name parameter', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/revision_chapters.php' => [
            'get' => [
                'summary' => 'List chapters with PDF (Revision Notes, optionally filtered by subject)',
                'operationId' => 'getRevisionChapters',
                'tags' => ['Revision Notes'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Class name (required)', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'CBSE Class 12 Revision Notes']],
                    ['name' => 'subject_name', 'in' => 'query', 'description' => 'Subject name (optional filter)', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'CBSE Class 12 Accountancy Revision Notes']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/RevisionChapter']]
                        ]
                    ]]]],
                    '400' => ['description' => 'Missing class_name parameter', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]]]
                ]
            ]
        ],
        '/cbse_lab.php' => [
            'get' => [
                'summary' => 'List CBSE Lab Manuals (optionally filtered by class/subject)',
                'operationId' => 'getCbseLab',
                'tags' => ['CBSE Lab Manuals'],
                'parameters' => [
                    ['name' => 'class_name', 'in' => 'query', 'description' => 'Filter by class (e.g. Class 10, Class 9)', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'Class 10']],
                    ['name' => 'subject_name', 'in' => 'query', 'description' => 'Filter by subject (e.g. Maths, Science)', 'required' => false, 'schema' => ['type' => 'string', 'example' => 'Maths']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success', 'content' => ['application/json' => ['schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => ['type' => 'boolean', 'example' => true],
                            'data' => ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/LabManual']]
                        ]
                    ]]]]
                ]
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
            'CbseClass' => [
                'type' => 'object',
                'properties' => [
                    'class_name' => ['type' => 'string', 'example' => 'CBSE Sample Papers for Class 6'],
                    'subject_count' => ['type' => 'integer', 'example' => 4],
                    'paper_count' => ['type' => 'integer', 'example' => 18]
                ]
            ],
            'CbseSubject' => [
                'type' => 'object',
                'properties' => [
                    'subject_name' => ['type' => 'string', 'example' => 'CBSE Sample Papers Class 6 Hindi'],
                    'paper_count' => ['type' => 'integer', 'example' => 3]
                ]
            ],
            'CbsePaper' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer', 'example' => 1],
                    'paper_name' => ['type' => 'string', 'example' => 'CBSE Class 6 Hindi Sample Paper 3'],
                    'paper_pdf' => ['type' => 'string', 'format' => 'uri', 'example' => 'https://ncert24.com/assets/ots/pdf/cbse-sample-paper-for-class-6-hindi-set-3.pdf'],
                    'paper_link' => ['type' => 'string', 'format' => 'uri'],
                    'subject_name' => ['type' => 'string']
                ]
            ],
            'IqClass' => [
                'type' => 'object',
                'properties' => [
                    'class_name' => ['type' => 'string', 'example' => 'Important Questions for Class 6'],
                    'subject_count' => ['type' => 'integer', 'example' => 2],
                    'chapter_count' => ['type' => 'integer', 'example' => 26]
                ]
            ],
            'IqSubject' => [
                'type' => 'object',
                'properties' => [
                    'subject_name' => ['type' => 'string', 'example' => 'CBSE Class 6 Social Science Important Questions'],
                    'chapter_count' => ['type' => 'integer', 'example' => 14]
                ]
            ],
            'IqChapter' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer', 'example' => 1],
                    'chapter_name' => ['type' => 'string', 'example' => 'Important Question Class 6 Social Science Chapter 14'],
                    'chapter_pdf' => ['type' => 'string', 'format' => 'uri'],
                    'chapter_link' => ['type' => 'string', 'format' => 'uri'],
                    'subject_name' => ['type' => 'string']
                ]
            ],
            'RevisionClass' => [
                'type' => 'object',
                'properties' => [
                    'class_name' => ['type' => 'string', 'example' => 'CBSE Class 12 Revision Notes'],
                    'subject_count' => ['type' => 'integer', 'example' => 7],
                    'chapter_count' => ['type' => 'integer', 'example' => 82]
                ]
            ],
            'RevisionSubject' => [
                'type' => 'object',
                'properties' => [
                    'subject_name' => ['type' => 'string', 'example' => 'CBSE Class 12 Accountancy Revision Notes'],
                    'chapter_count' => ['type' => 'integer', 'example' => 10]
                ]
            ],
            'RevisionChapter' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer', 'example' => 1],
                    'chapter_title' => ['type' => 'string', 'example' => 'CBSE Class 12 Accountancy Revision Notes Chapter 10'],
                    'chapter_pdf_link' => ['type' => 'string', 'format' => 'uri'],
                    'chapter_link' => ['type' => 'string', 'format' => 'uri'],
                    'subject_name' => ['type' => 'string']
                ]
            ],
            'LabManual' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer', 'example' => 1],
                    'class_name' => ['type' => 'string', 'example' => 'Class 10'],
                    'subject_name' => ['type' => 'string', 'example' => 'Maths'],
                    'title' => ['type' => 'string', 'example' => 'Class 10 Maths Lab Manual Activity 4 – Projects'],
                    'pdf_url' => ['type' => 'string', 'format' => 'uri'],
                    'chapter_link' => ['type' => 'string', 'format' => 'uri']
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
