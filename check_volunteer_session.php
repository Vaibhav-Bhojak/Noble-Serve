<?php
session_start();

header('Content-Type: application/json');

$response = [
    'logged_in' => false,
    'volunteer_name' => '',
    'volunteer_email' => '',
    'volunteer_skills' => '',
    'volunteer_tier' => 'Bronze'
];

if (isset($_SESSION['volunteer_id']) && isset($_SESSION['volunteer_name'])) {
    $response['logged_in'] = true;
    $response['volunteer_name'] = $_SESSION['volunteer_name'];
    $response['volunteer_email'] = $_SESSION['volunteer_email'] ?? '';
    $response['volunteer_skills'] = $_SESSION['volunteer_skills'] ?? '';
    
    // Calculate tier based on some metric (mock for now)
    $response['volunteer_tier'] = 'Gold'; // In real app, calculate from database
}

echo json_encode($response);
?>
