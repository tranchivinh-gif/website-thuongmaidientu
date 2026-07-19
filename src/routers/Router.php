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

        foreach ($this->routes[$method] ?? [] as $routeUri => $route) {

            $pattern = preg_replace('/\{[a-zA-Z]+\}/', '([0-9]+)', $routeUri);

            if (preg_match("#^" . $pattern . "$#", $uri, $matches)) {

                array_shift($matches);

                [$controller, $action] = explode('@', $route['action']);

                foreach ($route["middleware"] as $middleware) {

                    if (is_string($middleware)) {
                        (new $middleware())->handle();
                    } else {
                        (new $middleware["class"])->handle($middleware["roles"] ?? []);
                    }
                }

                $controller = new $controller();

                $controller->$action(...$matches);

                return;
            }
        }

        echo "Bạn lại tinh nghịch rồi! =))";
    }
}
