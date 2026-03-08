<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Simple routing
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove query strings if any
$request_uri = strtok($request_uri, '?');

echo json_encode([
    "debug" => true,
    "message" => "Router is working",
    "uri" => $request_uri,
    "method" => $request_method,
    "script" => $_SERVER['SCRIPT_NAME']
]);
?>