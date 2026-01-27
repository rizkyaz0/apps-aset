<?php

namespace Core;

class Router
{
    protected array $routes = [];

    public function get($uri, $action, $middleware = null)
    {
        $this->routes['GET'][$uri] = compact('action', 'middleware');
    }

    public function post($uri, $action, $middleware = null)
    {
        $this->routes['POST'][$uri] = compact('action', 'middleware');
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $route = $this->routes[$method][$uri] ?? null;

        if (!$route) {
            http_response_code(404);
            echo "404 Not Found";
            exit;
        }

        if ($route['middleware']) {
            Middleware::handle($route['middleware']);
        }

        [$controller, $method] = explode('@', $route['action']);
        $controller = "Controllers\\$controller";

        call_user_func([new $controller, $method]);
    }
}
