<?php

class Router
{
    private array $routes = [];

    // lấy uri và method trong web.php
    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    // gọi controler và method tương ứng
    public function dispatch($uri, $method)
    {
        $uri = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$method][$uri])) {

            [$controller, $action] = explode('@', $this->routes[$method][$uri]);

            $controller = new $controller();
            $controller->$action();
        } else {
            echo "404 Not Found";
        }
    }
}
