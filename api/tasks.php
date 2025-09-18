<?php
// api/tasks.php - Implements the API
require_once __DIR__ . '/../src/TaskModel.php';


$config = [
    'host' => 'localhost',
    'dbname' => 'todo_list',
    'user' => 'root',
    'pass' => ''
];
$model = new TaskModel($config);
function send($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
$matches = [];
if ($method === 'GET' && preg_match('#^/api/tasks/?$#', $uri)) {
    send(["success" => true, "data" => $model->getAll()]);
}
if ($method === 'GET' && preg_match('#^/api/tasks/(\d+)$#', $uri, $matches)) {
    $task = $model->get($matches[1]);
    if ($task) send(["success" => true, "data" => $task]);
    send(["success" => false, "message" => "Task not found"], 404);
}
if ($method === 'POST' && preg_match('#^/api/tasks/?$#', $uri)) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!isset($input['title']) || trim($input['title']) === '') {
        send(["success" => false, "message" => "Title is required"], 400);
    }
    $desc = isset($input['description']) ? $input['description'] : '';
    $task = $model->create($input['title'], $desc);
    send(["success" => true, "data" => $task], 201);
}
if ($method === 'PUT' && preg_match('#^/api/tasks/(\d+)$#', $uri, $matches)) {
    $input = json_decode(file_get_contents('php://input'), true);
    $fields = [];
    if (isset($input['title'])) $fields['title'] = $input['title'];
    if (isset($input['description'])) $fields['description'] = $input['description'];
    if (empty($fields)) send(["success" => false, "message" => "No fields to update"], 400);
    $task = $model->update($matches[1], $fields);
    send(["success" => true, "data" => $task]);
}
if ($method === 'PATCH' && preg_match('#^/api/tasks/(\d+)/toggle$#', $uri, $matches)) {
    $task = $model->toggle($matches[1]);
    if ($task) send(["success" => true, "data" => $task]);
    send(["success" => false, "message" => "Task not found"], 404);
}
if ($method === 'DELETE' && preg_match('#^/api/tasks/(\d+)$#', $uri, $matches)) {
    $ok = $model->delete($matches[1]);
    if ($ok) send(["success" => true, "message" => "Task deleted"]);
    send(["success" => false, "message" => "Task not found"], 404);
}
send(["success" => false, "message" => "Invalid request"], 400);
