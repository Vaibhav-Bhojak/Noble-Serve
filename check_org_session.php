<?php
session_start();

header('Content-Type: application/json');

$response = [
    'logged_in' => false,
    'org_name' => '',
    'contact_name' => ''
];

if (isset($_SESSION['org_id']) && isset($_SESSION['org_name'])) {
    $response['logged_in'] = true;
    $response['org_name'] = $_SESSION['org_name'];
    $response['contact_name'] = $_SESSION['contact_name'] ?? '';
}

echo json_encode($response);
?>
