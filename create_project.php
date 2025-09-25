<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: new_project.html');
    exit;
}

// Check if organization is logged in
if (!isset($_SESSION['org_id']) || !isset($_SESSION['org_name'])) {
    header('Location: org_login.php');
    exit;
}

require __DIR__ . '/config.php';

function post_trim(string $key): string {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
}

// Get organization data from session
$org_id = $_SESSION['org_id'];
$org_name = $_SESSION['org_name'];
$contact_person = $_SESSION['contact_name'];
$event_name = post_trim('event_name');
$description = post_trim('description');
$location = post_trim('location');
$date = post_trim('date');
$time = post_trim('time');
$volunteers_needed = post_trim('volunteers_needed');

// Handle skills selection
$skills = [];
$skill_options = ['teaching', 'medical', 'construction', 'art_craft', 'cooking', 'driving', 'translation', 'other'];
foreach ($skill_options as $skill) {
    if (isset($_POST['skills']) && in_array($skill, $_POST['skills'])) {
        $skills[] = $skill;
    }
}
$skills_string = implode(',', $skills);

// Validate required fields
$required = [$event_name, $description, $location, $date, $time, $volunteers_needed];
foreach ($required as $value) {
    if ($value === '') {
        http_response_code(400);
        echo 'Missing required fields.';
        exit;
    }
}

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo 'Invalid date format.';
    exit;
}

// Validate volunteers number
if (!is_numeric($volunteers_needed) || $volunteers_needed < 1) {
    http_response_code(400);
    echo 'Volunteers needed must be a positive number.';
    exit;
}

// Create projects table if it doesn't exist
$create_table_sql = "CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT NOT NULL,
    org_name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255) NOT NULL,
    event_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    volunteers_needed INT NOT NULL,
    skills_required TEXT,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE
)";

if (!$conn->query($create_table_sql)) {
    http_response_code(500);
    echo 'Failed to create projects table.';
    exit;
}

// Insert project data
// Ensure org_id column exists in projects table (handle older schemas)
$hasOrgId = true;
if ($res = $conn->query("SHOW COLUMNS FROM projects LIKE 'org_id'")) {
	$hasOrgId = $res->num_rows > 0;
	$res->close();
}
if (!$hasOrgId) {
	$conn->query("ALTER TABLE projects ADD COLUMN org_id INT NOT NULL AFTER id");
	// Re-check after attempting to alter
	if ($res = $conn->query("SHOW COLUMNS FROM projects LIKE 'org_id'")) {
		$hasOrgId = $res->num_rows > 0;
		$res->close();
	}
}

if ($hasOrgId) {
	$sql = 'INSERT INTO projects (
		org_id, org_name, contact_person, event_name, description, 
		location, event_date, event_time, volunteers_needed, skills_required
	) VALUES (?,?,?,?,?,?,?,?,?,?)';
} else {
	$sql = 'INSERT INTO projects (
		org_name, contact_person, event_name, description, 
		location, event_date, event_time, volunteers_needed, skills_required
	) VALUES (?,?,?,?,?,?,?,?,?)';
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare statement.';
    exit;
}

if ($hasOrgId) {
	$stmt->bind_param(
		'isssssssis',
		$org_id,
		$org_name,
		$contact_person,
		$event_name,
		$description,
		$location,
		$date,
		$time,
		$volunteers_needed,
		$skills_string
	);
} else {
	$stmt->bind_param(
		'sssssssis',
		$org_name,
		$contact_person,
		$event_name,
		$description,
		$location,
		$date,
		$time,
		$volunteers_needed,
		$skills_string
	);
}

if (!$stmt->execute()) {
    http_response_code(500);
    echo 'Failed to save project.';
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();
$conn->close();

// Redirect to success page or admin dashboard
header('Location: admin_org.php?success=project_created');
exit;
?>
