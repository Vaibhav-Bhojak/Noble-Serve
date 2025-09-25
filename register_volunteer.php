<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register_volunteer.html');
    exit;
}

require __DIR__ . '/config.php';

function post_trim(string $key): string {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
}

$full_name = post_trim('fullname');
$email = post_trim('email');
$phone = post_trim('phone');
$skills = post_trim('skills');
$availabilityValues = isset($_POST['availability']) && is_array($_POST['availability']) ? $_POST['availability'] : [];
$availability = implode(',', array_map('strval', $availabilityValues));

if ($full_name === '' || $email === '' || $phone === '' || $skills === '') {
    http_response_code(400);
    echo 'Missing required fields.';
    $conn->close();
    exit;
}

// Ensure volunteers table exists
$createSql = "CREATE TABLE IF NOT EXISTS volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(100) NOT NULL,
    skills VARCHAR(255) NOT NULL,
    availability TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (!$conn->query($createSql)) {
    http_response_code(500);
    echo 'Failed to ensure volunteers table exists.';
    $conn->close();
    exit;
}

// Prevent duplicate email
$check = $conn->prepare('SELECT id FROM volunteers WHERE email = ? LIMIT 1');
if (!$check) {
    http_response_code(500);
    echo 'Failed to prepare duplicate check.';
    $conn->close();
    exit;
}
$check->bind_param('s', $email);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    http_response_code(409);
    header('Location: register_failed.html');
    $check->close();
    $conn->close();
    exit;
}
$check->close();

// Insert volunteer
$sql = 'INSERT INTO volunteers (full_name, email, phone, skills, availability) VALUES (?,?,?,?,?)';
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare statement.';
    $conn->close();
    exit;
}
$stmt->bind_param('sssss', $full_name, $email, $phone, $skills, $availability);

if (!$stmt->execute()) {
    http_response_code(500);
    echo 'Failed to save volunteer.';
    $stmt->close();
    $conn->close();
    exit;
}

$newVolunteerId = $conn->insert_id;
$stmt->close();

session_start();
$_SESSION['volunteer_id'] = $newVolunteerId;
$_SESSION['volunteer_name'] = $full_name;
$_SESSION['volunteer_email'] = $email;

$conn->close();

header('Location: admin_volunteer.php');
exit;
