<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function get(string $path, array $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void {
<<<<<<< HEAD
        $path = (string)parse_url($uri, PHP_URL_PATH);
        $basePath = app_base_path();
        if ($basePath !== '' && ($path === $basePath || str_starts_with($path, $basePath . '/'))) {
            $path = substr($path, strlen($basePath));
=======
        $path = parse_url($uri, PHP_URL_PATH);
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        if ($scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        }
        $path = '/' . trim($path, '/');

        if (isset($this->routes[$method][$path])) {
            [$controllerClass, $action] = $this->routes[$method][$path];
            $controller = new $controllerClass();
            $controller->$action();
            return;
        }

        http_response_code(404);
        echo "<h1>404 - Không tìm thấy trang</h1><a href='" . base_url('/') . "'>Về trang chủ</a>";
    }
}
