<?php
namespace App\Core;

class Router {
    private array $routes = [];
    private array $before = [];
    private Response $response;

    public function __construct() {
        $this->response = new Response();
    }

    public function get(string $path, $callback): void {
        $this->addRoute('GET', $path, $callback);
    }

    public function post(string $path, $callback): void {
        $this->addRoute('POST', $path, $callback);
    }

    public function put(string $path, $callback): void {
        $this->addRoute('PUT', $path, $callback);
    }

    public function delete(string $path, $callback): void {
        $this->addRoute('DELETE', $path, $callback);
    }

    private function addRoute(string $method, string $path, $callback): void {
        $this->routes[$method][$path] = $callback;
    }

    public function before(string $prefix, callable $fn): void {
        $this->before[] = [$prefix, $fn];
    }

    public function dispatch(string $uri) {
        $method = $_SERVER['REQUEST_METHOD'];
        $path   = parse_url($uri, PHP_URL_PATH);

        foreach ($this->before as [$prefix, $fn]) {
            if (str_starts_with($path, $prefix)) {
                $result = call_user_func($fn);
                if ($result === false) return;
            }
        }

        $callback = $this->routes[$method][$path] ?? null;

        if (!$callback) {
            $this->response->error(404, 'Route not found!');
        }

        if (is_array($callback)) {
            $controllerName = $callback[0];
            $methodName = $callback[1];
        } elseif (is_string($callback) && str_contains($callback, '@')) {
            [$controllerName, $methodName] = explode('@', $callback);
            $controllerName = 'App\\Controllers\\$controllerName';
        } else {
            $this->response->error(404, 'Route not found!');

        }

        if (!class_exists($controllerName)) {
            $this->response->error(404, 'Controller not found!');
        }

        $controller = new $controllerName;

        if (!method_exists($controller, $methodName)) {
            $this->response->error(404, 'Method not found!');
        }

        call_user_func([$controller, $methodName]);
    }
}
