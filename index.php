<?php
require_once 'core/identifier.php';
require_once 'core/database.php';
require_once 'core/controller.php';

$url = isset($_GET['url']) ? explode('/', rtrim($_GET['url'], '/')) : [];

if (!empty($url[0])) {
    $controllerName = strtolower($url[0]);
    $controllerFile = "controllers/$controllerName.php";

    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $controllerName();

        $method = $url[1] ?? 'index';
        $params = array_slice($url, 2);

        if (method_exists($controller, $method)) {
            call_user_func_array([$controller, $method], $params);
        } else {
            http_response_code(404);
            echo "Method not found!";
        }
    } else {
        http_response_code(404);
        echo "Controller not found!";
    }
} else {
    require_once 'views/home.php';
}
?>