<?php

// home mặc định
$router->get('/', 'HomeController@index');
$router->get('/logout', 'HomeController@logout');

// đăng nhập
$router->post('/login', 'AuthController@handleLogin', ['GuestMiddleware']);
$router->get('/login', 'AuthController@login', ['GuestMiddleware']);

// tài khoản
$router->get(
    "/my-account",
    "UserController@index",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/my-account/update",
    "UserController@update",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

// đăng ký
$router->post('/signup', 'AuthController@handleSignup', ['GuestMiddleware']);
$router->get('/signup', 'AuthController@signup', ['GuestMiddleware']);

$router->get('/setup/shop', 'ShopController@setUpShop', ['AuthMiddleware']);
$router->post('/setup/shop', 'ShopController@createShop', ['AuthMiddleware']);

// sản phẩm
$router->get('/products', 'ProductController@index');

$router->get('/products/category/{productid:int}', 'ProductController@productOfCategory');

// quản lý sản phẩm
$router->get(
    '/manage-products',
    'ProductController@manageProducts',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->get(
    '/manage-products/add',
    'ProductController@formAdd',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->post(
    '/manage-products/add',
    'ProductController@add',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->get(
    '/manage-products/edit/{productid:int}',
    'ProductController@formEdit',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->post(
    '/manage-products/delete/{productid:int}',
    'ProductController@delete',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->post(
    '/manage-products/edit/{productid:int}',
    'ProductController@edit',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

// quản lý đơn hàng
$router->get(
    '/manage-orders',
    'OrderController@manageOrders',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->post(
    '/manage-orders/change-status/{orderID:int}',
    'OrderController@changeStatusByManager',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

// tìm kiếm sản phẩm
$router->get('/search/{productname}', 'ProductController@search');

// chi tiết sản phẩm
$router->get("/product/detail/{id:int}", "ProductController@detail");

// giỏ hàng
$router->get(
    "/cart",
    "CartController@index",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/cart/add/{id:int}",
    "CartController@add",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/cart/delete",
    "CartController@delete",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

// đơn hàng
$router->get(
    "/my-orders",
    "OrderController@index",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/orders/place",
    "OrderController@addOrder",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/my-orders/change-status/{orderID:int}",
    "OrderController@updateStatusOfOrderDetailByByUser",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/my-orders/change-status/return",
    "OrderController@formReturn",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

$router->post(
    "/my-orders/change-status/returnConfirm",
    "OrderController@returnOrder",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [3]
        ]
    ]
);

// yêu cầu

$router->post(
    "/handle-request",
    "RequestCustomerController@index",
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

$router->post(
    '/handle-request/{RequestID:int}',
    'RequestCustomerController@handleRequest',
    [
        [
            "class" => "AuthMiddleware",
            "roles" => [2]
        ]
    ]
);

// Shop

$router->get('/shops/{ShopID:int}', 'ShopController@show');
