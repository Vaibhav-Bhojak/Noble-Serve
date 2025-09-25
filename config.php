<?php
// Database configuration and connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'nobleserve';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    http_response_code(500);
    die('Database connection failed');
}
$conn->set_charset('utf8mb4');
?>


