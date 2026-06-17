<?php
require_once 'vendor/autoload.php';
require_once 'app/models/ProductModel.php';
require_once 'app/helpers/SessionHelper.php';
require_once 'app/helpers/JwtHelper.php';

SessionHelper::start();

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Check if it is an API request
if (isset($url[0]) && strtolower($url[0]) === 'api') {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        exit(0);
    }

    // Auto-parse JSON input
    $inputJSON = file_get_contents('php://input');
    $_POST_JSON = json_decode($inputJSON, true);
    if (is_array($_POST_JSON)) {
        $_POST = array_merge($_POST, $_POST_JSON);
    }

    $resource = isset($url[1]) ? strtolower($url[1]) : '';
    $controllerName = 'Api' . ucfirst($resource) . 'Controller';

    if (!file_exists('app/controllers/' . $controllerName . '.php')) {
        http_response_code(404);
        echo json_encode(['error' => "API Endpoint /api/$resource not found"]);
        exit;
    }

    require_once 'app/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();

    $method = $_SERVER['REQUEST_METHOD'];
    $action = '';
    $params = [];

    $explicitAction = isset($url[2]) ? $url[2] : '';

    if (is_numeric($explicitAction) && isset($url[3]) && $url[3] !== '') {
        $action = $url[3];
        $params = [$explicitAction];
        if (count($url) > 4) {
            $params = array_merge($params, array_slice($url, 4));
        }
    } else if ($explicitAction && !is_numeric($explicitAction)) {
        $action = $explicitAction;
        $params = array_slice($url, 3);
    } else {
        $id = $explicitAction;
        switch ($method) {
            case 'GET':
                if ($id !== '') {
                    $action = 'show';
                    $params = [$id];
                } else {
                    $action = 'index';
                }
                break;
            case 'POST':
                if ($id !== '') {
                    $action = 'update';
                    $params = [$id];
                } else {
                    $action = 'create';
                }
                break;
            case 'PUT':
            case 'PATCH':
                $action = 'update';
                if ($id !== '') {
                    $params = [$id];
                }
                break;
            case 'DELETE':
                $action = 'delete';
                if ($id !== '') {
                    $params = [$id];
                }
                break;
        }
    }

    if (!method_exists($controller, $action)) {
        http_response_code(404);
        echo json_encode(['error' => "Action '$action' not found for endpoint /api/$resource"]);
        exit;
    }

    try {
        call_user_func_array([$controller, $action], $params);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// Normal MVC controller routing
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'ProductController';
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

if (!file_exists('app/controllers/' . $controllerName . '.php')) {
    die('Controller not found');
}
require_once 'app/controllers/' . $controllerName . '.php';
$controller = new $controllerName();
if (!method_exists($controller, $action)) {
    die('Action not found');
}
call_user_func_array([$controller, $action], array_slice($url, 2));