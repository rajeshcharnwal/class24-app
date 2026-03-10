<?php
/**
 * Revision Notes - List chapters for a class (optionally filtered by subject)
 * Usage: revision_chapters.php?class_name=CBSE Class 12 Revision Notes&subject_name=CBSE Class 12 Accountancy Revision Notes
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
    "SELECT id, chapter_title, chapter_pdf_link, chapter_link, subject_name
     FROM revision_notes
     $where
     ORDER BY chapter_title ASC"
);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id'               => (int) $row['id'],
        'chapter_title'    => $row['chapter_title'],
        'chapter_pdf_link' => $row['chapter_pdf_link'],
        'chapter_link'     => $row['chapter_link'],
        'subject_name'     => $row['subject_name']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
