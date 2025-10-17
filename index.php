<?php
session_start();

// Autoload classes
spl_autoload_register(function ($class_name) {
    include '../src/controllers/' . $class_name . '.php';
});

// Include database configuration
require_once '../src/config/database.php';

// Routing logic
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
    case 'register':
        include 'register.php';
        break;
    case 'login':
        include 'login.php';
        break;
    case 'dashboard':
        include 'dashboard.php';
        break;
    case 'exercises':
        include 'exercises.php';
        break;
    case 'training':
        include 'training.php';
        break;
    case 'weekly-plan':
        include 'weekly-plan.php';
        break;
    case 'statistics':
        include 'statistics.php';
        break;
    default:
        include 'dashboard.php';
        break;
}
?>