<?php
// Return projects created by a specific organization as JSON
// Source of org: ?org_id=123 or current logged-in org session

session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	http_response_code(405);
	echo json_encode(['error' => 'Method not allowed']);
	exit;
}

require __DIR__ . '/config.php';

function qp(string $key, $default = null) {
	return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}

// Determine organization id: prefer explicit query param, fallback to session
$orgIdParam = qp('org_id');
$orgId = null;
if ($orgIdParam !== null && $orgIdParam !== '' && ctype_digit($orgIdParam)) {
	$orgId = (int)$orgIdParam;
} elseif (isset($_SESSION['org_id']) && is_numeric($_SESSION['org_id'])) {
	$orgId = (int)$_SESSION['org_id'];
}

if ($orgId === null || $orgId <= 0) {
	http_response_code(400);
	echo json_encode(['error' => 'Organization not specified']);
	$conn->close();
	exit;
}

// Optional filters
$status = qp('status'); // e.g., active, completed, cancelled
$limit = qp('limit', '100');
$offset = qp('offset', '0');

$limit = ctype_digit($limit) ? (int)$limit : 100;
$offset = ctype_digit($offset) ? (int)$offset : 0;
if ($limit < 1 || $limit > 200) { $limit = 100; }
if ($offset < 0) { $offset = 0; }

// Build SQL
$where = ['p.org_id = ?'];
$types = 'i';
$params = [$orgId];

if ($status !== null && $status !== '') {
	$where[] = 'p.status = ?';
	$types .= 's';
	$params[] = $status;
}

$whereSql = 'WHERE ' . implode(' AND ', $where);

$sql = "SELECT
	 p.id, p.org_id, p.org_name, p.contact_person, p.event_name, p.description,
	 p.location, p.event_date, p.event_time, p.volunteers_needed, p.skills_required, p.status,
	 p.created_at, p.updated_at
FROM projects p
$whereSql
ORDER BY p.created_at DESC
LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
	http_response_code(500);
	echo json_encode(['error' => 'Failed to prepare query']);
	$conn->close();
	exit;
}

// Append paging params
$types .= 'ii';
$params[] = $limit;
$params[] = $offset;

$bindParams = [];
$bindParams[] = & $types;
for ($i = 0; $i < count($params); $i++) {
	$bindParams[] = & $params[$i];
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
	'org_id' => $orgId,
	'count' => count($rows),
	'items' => $rows
]);

$stmt->close();
$conn->close();
?>


