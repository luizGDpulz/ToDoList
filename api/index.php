<?php
// api/index.php - Simple router
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
if (preg_match('#^/api/tasks#', $uri)) {
    require __DIR__ . '/tasks.php';
    exit;
}
http_response_code(404);
echo json_encode(["success" => false, "message" => "Endpoint not found"]);
