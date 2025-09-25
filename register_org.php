<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register_org.html');
    exit;
}

require __DIR__ . '/config.php';

function post_trim(string $key): string {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
}

$org_name = post_trim('org_name');
$org_type = post_trim('org_type');
$tax_id = post_trim('tax_id');
$founding_date = post_trim('founding_date');
$mission = post_trim('mission');
$contact_name = post_trim('contact_name');
$contact_role = post_trim('contact_role');
$email = post_trim('email');
$phone = post_trim('phone');
$address = post_trim('address');
$city = post_trim('city');
$country = post_trim('country');
$zip = post_trim('zip');
$website = post_trim('website');
$social = post_trim('social');
$terms = isset($_POST['terms']) ? 1 : 0;

$required = [$org_name, $org_type, $tax_id, $founding_date, $mission, $contact_name, $contact_role, $email, $phone, $address, $city, $country, $zip];
foreach ($required as $value) {
    if ($value === '') {
        http_response_code(400);
        echo 'Missing required fields.';
        exit;
    }
}
if ($terms !== 1) {
    http_response_code(400);
    echo 'You must agree to the terms.';
    exit;
}

$sql = 'INSERT INTO organizations (
    org_name, org_type, tax_id, founding_date, mission,
    contact_name, contact_role, email, phone,
    address, city, country, zip,
    website, social, terms_accepted
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';

$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare statement.';
    exit;
}

$stmt->bind_param(
    'ssssssssssssssis',
    $org_name,
    $org_type,
    $tax_id,
    $founding_date,
    $mission,
    $contact_name,
    $contact_role,
    $email,
    $phone,
    $address,
    $city,
    $country,
    $zip,
    $website,
    $social,
    $terms
);

if (!$stmt->execute()) {
    http_response_code(500);
    echo 'Failed to save organization.';
    $stmt->close();
    $conn->close();
    exit;
}

$newOrgId = $conn->insert_id;
$stmt->close();

// Start a session and set org context after successful registration
session_start();
$_SESSION['org_id'] = $newOrgId;
$_SESSION['org_name'] = $org_name;
$_SESSION['org_email'] = $email;
$_SESSION['contact_name'] = $contact_name;

$conn->close();

header('Location: admin_org.php');
exit;
?>


