<?php

// sản phẩm
$router->get('/api/products', 'ApiProductController@index');

$router->get("/api/products/{id:int}", "ApiProductController@detail");

$router->post(
    "/api/products",
    "ApiProductController@add",
    [
        [
            "class" => "ApiAuthMiddleware"
        ],
        [
            "class" => "ApiRoleMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->put('/api/products/{id:int}', 'ApiProductController@add', ['ApiAuthMiddleware']);

// đăng nhập
$router->post('/api/login', 'ApiAuthController@login');
