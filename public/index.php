<?php
// Front controller
require __DIR__ . '/../app/bootstrap.php';

use App\Core\View;
use App\Controllers\HomeController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$base = rtrim(str_replace('\\','/',$scriptName), '/');
$path = '/' . trim(substr($uri, strlen($base)), '/');
if ($path == '/' || $path == '') {
    $controller = new HomeController();
    $controller->index();
    exit;
}
// if starts with legacy, render legacy file
if (strpos($path, '/legacy') === 0) {
    $p = ltrim(substr($path, strlen('/legacy')), '/');
    $c = new HomeController();
    $c->legacy($p ?: 'index');
    exit;
}

// Map /controller/action/params
$parts = array_values(array_filter(explode('/', $path)));
$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'HomeController';
$action = $parts[1] ?? 'index';
$params = array_slice($parts, 2);
$controllerClass = 'App\\Controllers\\' . $controllerName;
if (class_exists($controllerClass)) {
    $c = new $controllerClass();
    if (method_exists($c, $action)) {
        call_user_func_array([$c, $action], $params);
        exit;
    }
}
http_response_code(404);
echo "<h1>404 Not Found</h1>";
