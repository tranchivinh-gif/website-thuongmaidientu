<?php

class Router
{
    private array $routes = [];

    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function dispatch($uri, $method)
    {
        if (isset($this->routes[$method][$uri])) {

            [$controller, $action] = explode('@', $this->routes[$method][$uri]);

            $controller = new $controller();
            $controller->$action();
        } else {
            echo "404 Not Found";
        }
    }
}
