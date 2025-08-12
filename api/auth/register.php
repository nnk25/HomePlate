<?php
require_once '../../includes/Auth.php';
require_once '../../includes/Response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::methodNotAllowed();
}

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->email) || !isset($data->password)) {
    Response::error('Email and password are required');
}

$role = isset($data->role) ? $data->role : 'customer';

$auth = new Auth();
$result = $auth->register($data->email, $data->password, $role);

if (isset($result['error'])) {
    Response::error($result['error']);
} else {
    Response::success($result, 'Registration successful');
}
?>