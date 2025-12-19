<?php
class Router
{
    public static function route($url)
    {
        // Controllers
        $controller = ($url[0] ?? 'index');
        $controller = ucfirst($controller) . 'Controller'; // IndexController
        $method = ($url[1] ?? 'index');
        $params = array_slice($url, 2);

        // Does the controller file exist?
        $controllerFile = 'controllers/' . $controller . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "404 - Controller not found: $controllerFile";
            return;
        }

        require_once $controllerFile;

        // Does the controller class exist?
        if (!class_exists($controller, false)) {
            http_response_code(404);
            echo "44 - Class not found in $controller";
            return;
        }

        $controllerInstance = new $controller();

        // Does the method exist in the controller?
        if (!method_exists($controllerInstance, $method)) {
            http_response_code(404);
            echo "404 - Method not found: $method";
            return;
        }

        // Call the method
        call_user_func_array([$controllerInstance, $method], $params);
    }
}