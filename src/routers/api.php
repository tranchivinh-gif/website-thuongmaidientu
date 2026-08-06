<?php

// sản phẩm
$router->get('/api/products', 'ApiProductController@index');

$router->get("/api/products/{id:int}", "ApiProductController@show");

$router->post(
    "/api/products",
    "ApiProductController@store",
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

$router->post(
    "/api/products/{id:int}",
    "ApiProductController@update",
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

$router->delete(
    "/api/products/{id:int}",
    "ApiProductController@delete",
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

// đăng nhập
$router->post('/api/login', 'ApiAuthController@login');
