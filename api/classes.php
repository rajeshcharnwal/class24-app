<?php
/**
 * NCERT Books - List unique classes
 * JSON response setup by Rajesh Kumar
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$result = $conn->query(
    "SELECT class, COUNT(DISTINCT subject) as subject_count
     FROM ncert_books
     GROUP BY class
     ORDER BY class ASC"
);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Query failed', 'data' => null]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'class'         => $row['class'],
        'subject_count' => (int) $row['subject_count']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
