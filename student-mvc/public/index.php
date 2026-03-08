<?php
require_once __DIR__ . '/../app/config/config.php';

$controller = $_GET['controller'] ?? 'auth';
$action     = $_GET['action'] ?? 'login';

switch ($controller) {
    case 'auth':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $ctrl = new AuthController($pdo);
        break;
    case 'student':
        require_once __DIR__ . '/../app/controllers/StudentController.php';
        $ctrl = new StudentController($pdo);
        break;
    default:
        die('Unknown controller');
}

if (!method_exists($ctrl, $action)) {
    die('Unknown action');
}

$ctrl->$action();