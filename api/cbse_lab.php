<?php
/**
 * CBSE Lab Manuals - List all lab manuals with optional class/subject filter
 * Usage: cbse_lab.php
 *        cbse_lab.php?class_name=Class 10
 *        cbse_lab.php?class_name=Class 10&subject_name=Maths
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$className   = $_GET['class_name'] ?? '';
$subjectName = $_GET['subject_name'] ?? '';

$where  = "WHERE 1=1";
$types  = '';
$params = [];

if (!empty($className)) {
    $where .= " AND class_name = ?";
    $types .= 's';
    $params[] = $className;
}

if (!empty($subjectName)) {
    $where .= " AND subject_name = ?";
    $types .= 's';
    $params[] = $subjectName;
}

$sql = "SELECT id, class_name, subject_name, title, pdf_url, chapter_link
        FROM cbse_lab_manuals
        $where
        ORDER BY class_name ASC, subject_name ASC, title ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id'           => (int) $row['id'],
        'class_name'   => $row['class_name'],
        'subject_name' => $row['subject_name'],
        'title'        => $row['title'],
        'pdf_url'      => $row['pdf_url'],
        'chapter_link' => $row['chapter_link']
    ];
}

echo json_encode(['success' => true, 'data' => $data]);
