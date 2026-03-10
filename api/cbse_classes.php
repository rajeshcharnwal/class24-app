<?php
/**
 * CBSE Sample Papers - List unique classes
 * JSON response setup by Rajesh Kumar
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$result = $conn->query(
    "SELECT class_name, COUNT(DISTINCT subject_name) as subject_count, COUNT(*) as paper_count
     FROM cbse_sample_papers
     GROUP BY class_name
     ORDER BY class_name ASC"
);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Query failed', 'data' => null]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'class_name'    => $row['class_name'],
        'subject_count' => (int) $row['subject_count'],
        'paper_count'   => (int) $row['paper_count']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
