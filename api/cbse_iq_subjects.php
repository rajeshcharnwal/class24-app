<?php
/**
 * CBSE Important Questions - List subjects for a class
 * Usage: cbse_iq_subjects.php?class_name=Important Questions for Class 6
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$className = $_GET['class_name'] ?? '';

if (empty($className)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'class_name parameter is required', 'data' => null]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT subject_name, COUNT(*) as chapter_count
     FROM cbse_important_questions
     WHERE class_name = ?
     GROUP BY subject_name
     ORDER BY subject_name ASC"
);
$stmt->bind_param('s', $className);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'subject_name'  => $row['subject_name'],
        'chapter_count' => (int) $row['chapter_count']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
