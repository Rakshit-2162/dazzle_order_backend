<?php
$serverHost = "localhost";
$user = "u233410051_dazzle_order";
$password = "=U2:@e/xge?q";
$database = "u233410051_dazzle_order";

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Origin: *");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$connection = new mysqli($serverHost, $user, $password, $database);


if (!$connection) {
 
    die("Connection failed: " . mysqli_connect_error());
 
}
?>