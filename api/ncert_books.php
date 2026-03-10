<?php
//Rajesh Kumar
/**
 * NCERT Books API
 * JSON responses
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$id     = isset($_GET['id'])     ? trim($_GET['id'])     : null;
$class  = isset($_GET['class'])  ? trim($_GET['class'])  : null;
$subject= isset($_GET['subject'])? trim($_GET['subject']): null;
$limit  = isset($_GET['limit'])  ? min(500, max(1, (int)$_GET['limit'])) : 100;
$offset = isset($_GET['offset']) ? max(0, (int)$_GET['offset']) : 0;

// Single book by ID
if ($id !== null && $id !== '') {
    $stmt = $conn->prepare("SELECT id, chapter_link, pdf_link, class, subject, chapter, created_at FROM ncert_books WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Book not found', 'data' => null]);
    }
    exit;
}

// List with filters
$where = [];
$params = [];
$types = '';

if ($class) {
    $where[] = 'class = ?';
    $params[] = $class;
    $types .= 's';
}
if ($subject) {
    $where[] = 'subject = ?';
    $params[] = $subject;
    $types .= 's';
}

$sql = "SELECT id, chapter_link, pdf_link, class, subject, chapter, created_at FROM ncert_books";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY class, subject, chapter ASC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$stmt->close();

// Total count (without limit)
$countSql = "SELECT COUNT(*) as total FROM ncert_books";
if (!empty($where)) {
    $countSql .= " WHERE " . implode(' AND ', $where);
    $stmt = $conn->prepare($countSql);
    $stmt->bind_param(substr($types, 0, -2), ...array_slice($params, 0, -2));
} else {
    $stmt = $conn->prepare($countSql);
}
$stmt->execute();
$total = (int) $stmt->get_result()->fetch_assoc()['total'];
if (isset($stmt)) $stmt->close();

echo json_encode([
    'success' => true,
    'data'    => $data,
    'total'   => $total,
    'limit'   => $limit,
    'offset'  => $offset
]);
