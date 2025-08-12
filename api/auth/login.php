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

$auth = new Auth();
$result = $auth->login($data->email, $data->password);

if (isset($result['error'])) {
    Response::error($result['error'], 401);
} else {
    Response::success($result);
}
?>