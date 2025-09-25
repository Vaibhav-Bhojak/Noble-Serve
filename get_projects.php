<?php
// Return projects (volunteer work) as JSON with optional filters
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	http_response_code(405);
	echo json_encode(['error' => 'Method not allowed']);
	exit;
}

require __DIR__ . '/config.php';

// Helper to read and sanitize query params
function qp(string $key, $default = null) {
	return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}

// Filters
$id = qp('id');
$orgId = qp('org_id');
$status = qp('status', 'active');
$search = qp('search');
$location = qp('location');
$skills = qp('skills'); // comma-separated required skills
$dateFrom = qp('date_from'); // YYYY-MM-DD
$dateTo = qp('date_to');   // YYYY-MM-DD

// Pagination
$limit = qp('limit', '50');
$offset = qp('offset', '0');

// Validate numbers
$limit = ctype_digit($limit) ? (int)$limit : 50;
$offset = ctype_digit($offset) ? (int)$offset : 0;
if ($limit < 1 || $limit > 200) { $limit = 50; }
if ($offset < 0) { $offset = 0; }

// Build dynamic WHERE clause
$where = [];
$params = [];
$types = '';

if ($id !== null && $id !== '') {
	$where[] = 'p.id = ?';
	$types .= 'i';
	$params[] = (int)$id;
}

if ($orgId !== null && $orgId !== '') {
	$where[] = 'p.org_id = ?';
	$types .= 'i';
	$params[] = (int)$orgId;
}

if ($status !== null && $status !== '') {
	$where[] = 'p.status = ?';
	$types .= 's';
	$params[] = $status;
}

if ($location !== null && $location !== '') {
	$where[] = 'p.location LIKE ?';
	$types .= 's';
	$params[] = '%' . $location . '%';
}

if ($search !== null && $search !== '') {
	$where[] = '(p.event_name LIKE ? OR p.description LIKE ? OR p.org_name LIKE ?)';
	$types .= 'sss';
	$like = '%' . $search . '%';
	$params[] = $like;
	$params[] = $like;
	$params[] = $like;
}

if ($skills !== null && $skills !== '') {
	// Require that each provided skill fragment appears in skills_required
	$skillParts = array_filter(array_map('trim', explode(',', $skills)));
	foreach ($skillParts as $sp) {
		$where[] = 'p.skills_required LIKE ?';
		$types .= 's';
		$params[] = '%' . $sp . '%';
	}
}

if ($dateFrom !== null && $dateFrom !== '') {
	$where[] = 'p.event_date >= ?';
	$types .= 's';
	$params[] = $dateFrom;
}

if ($dateTo !== null && $dateTo !== '') {
	$where[] = 'p.event_date <= ?';
	$types .= 's';
	$params[] = $dateTo;
}

$whereSql = '';
if (!empty($where)) {
	$whereSql = 'WHERE ' . implode(' AND ', $where);
}

// Build SQL
$sql = "SELECT \n\t p.id, p.org_id, p.org_name, p.contact_person, p.event_name, p.description,\n\t p.location, p.event_date, p.event_time, p.volunteers_needed, p.skills_required, p.status,\n\t p.created_at, p.updated_at\nFROM projects p\n$whereSql\nORDER BY p.event_date ASC, p.event_time ASC\nLIMIT ? OFFSET ?";

// Prepare statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
	http_response_code(500);
	echo json_encode(['error' => 'Failed to prepare query']);
	exit;
}

// Bind dynamic params + limit/offset
$typesWithPage = $types . 'ii';
$paramsWithPage = $params;
$paramsWithPage[] = $limit;
$paramsWithPage[] = $offset;

// bind_param requires references when using call_user_func_array
$bindParams = [];
$bindParams[] = & $typesWithPage;
for ($i = 0; $i < count($paramsWithPage); $i++) {
	$bindParams[] = & $paramsWithPage[$i];
}

call_user_func_array([$stmt, 'bind_param'], $bindParams);

if (!$stmt->execute()) {
	http_response_code(500);
	echo json_encode(['error' => 'Failed to execute query']);
	$stmt->close();
	$conn->close();
	exit;
}

$result = $stmt->get_result();
$rows = [];
while ($row = $result->fetch_assoc()) {
	$rows[] = $row;
}

echo json_encode([
	'count' => count($rows),
	'items' => $rows
]);

$stmt->close();
$conn->close();
?>


