<?php

require_once __DIR__ . "/../vendor/autoload.php";

use App\Controller\DepartementController;
use App\Controller\EmployeController;

// Simple routeur
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) {
    case '/':
    case '/departements':
        DepartementController::index();
        break;
        
    case '/departements/create':
        if ($method === 'POST') {
            DepartementController::store();
        } else {
            DepartementController::create();
        }
        break;

    case '/employes':
        EmployeController::index();
        break;

    case '/employes/create':
        if ($method === 'POST') {
            EmployeController::store();
        } else {
            EmployeController::create();
        }
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
