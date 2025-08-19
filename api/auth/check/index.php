<?php
    require_once '../../../includes/Auth.php';
    require_once '../../../includes/Response.php';

    $auth = new Auth();

    switch($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            if(isset($_GET['email'])) {
                return $auth->checkUserExists($_GET['email']);
            }
            Response::error("email required");
            break;
        default:
            Response::methodNotAllowed();
    }   