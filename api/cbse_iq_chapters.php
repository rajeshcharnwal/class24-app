<?php
/**
 * CBSE Important Questions - List chapters for a class (optionally filtered by subject)
 * Usage: cbse_iq_chapters.php?class_name=Important Questions for Class 6&subject_name=CBSE Class 6 Social Science Important Questions
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$className   = $_GET['class_name'] ?? '';
$subjectName = $_GET['subject_name'] ?? '';

if (empty($className)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'class_name parameter is required', 'data' => null]);
    exit;
}

$where  = "WHERE class_name = ?";
$types  = 's';
$params = [$className];

if (!empty($subjectName)) {
    $where .= " AND subject_name = ?";
    $types .= 's';
    $params[] = $subjectName;
}

$stmt = $conn->prepare(
    "SELECT id, chapter_name, chapter_pdf, chapter_link, subject_name
     FROM cbse_important_questions
     $where
     ORDER BY chapter_name ASC"
);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id'           => (int) $row['id'],
        'chapter_name' => $row['chapter_name'],
        'chapter_pdf'  => $row['chapter_pdf'],
        'chapter_link' => $row['chapter_link'],
        'subject_name' => $row['subject_name']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
