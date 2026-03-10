<?php
/**
 * CBSE Sample Papers - List papers for a class + subject
 * Usage: cbse_papers.php?class_name=CBSE Sample Papers for Class 6&subject_name=CBSE Sample Papers Class 6 Hindi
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
    "SELECT id, paper_name, paper_pdf, paper_link, subject_name
     FROM cbse_sample_papers
     $where
     ORDER BY paper_name ASC"
);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id'           => (int) $row['id'],
        'paper_name'   => $row['paper_name'],
        'paper_pdf'    => $row['paper_pdf'],
        'paper_link'   => $row['paper_link'],
        'subject_name' => $row['subject_name']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
