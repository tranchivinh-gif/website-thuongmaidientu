<?php

class Router
{
    private array $routes = [];

    // lấy uri và method trong web.php
    public function get($uri, $action, $middleware = [])
    {
        $this->routes['GET'][$uri] = [
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    public function post($uri, $action, $middleware = [])
    {
        $this->routes['POST'][$uri] = [
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    // gọi controler và method tương ứng
    public function dispatch($uri, $method)
    {
        $uri = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$method][$uri])) {

            $route = $this->routes[$method][$uri];

            [$controller, $action] = explode('@', $route['action']);

            foreach ($route['middleware'] as $middleware) {
                (new $middleware())->handle();
            }

            $controller = new $controller();
            $controller->$action();
        } else {
            echo "404 Not Found";
        }
    }
}
