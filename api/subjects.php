<?php
/**
 * NCERT Books - List unique subjects
 * JSON response
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$class = isset($_GET['class']) ? trim($_GET['class']) : null;

$sql = "SELECT subject, COUNT(*) as chapter_count FROM ncert_books";
$params = [];
$types = '';

if ($class) {
    $sql .= " WHERE class = ?";
    $params[] = $class;
    $types = 's';
}
$sql .= " GROUP BY subject ORDER BY subject ASC";

if ($params) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Query failed', 'data' => null]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'subject'       => $row['subject'],
        'chapter_count' => (int) $row['chapter_count']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
