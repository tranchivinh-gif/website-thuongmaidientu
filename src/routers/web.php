<?php

// home mặc định
$router->get('/', 'HomeController@index');
$router->get('/logout', 'HomeController@logout');

// đăng nhập
$router->post('/login', 'AuthController@handleLogin', ['GuestMiddleware']);
$router->get('/login', 'AuthController@login', ['GuestMiddleware']);

// đăng ký
$router->post('/signup', 'AuthController@handleSignup', ['GuestMiddleware']);
$router->get('/signup', 'AuthController@signup', ['GuestMiddleware']);

// sản phẩm
$router->get('/products', 'ProductController@index');

// tìm kiếm sản phẩm
$router->get('/search', 'ProductController@search');

// chi tiết sản phẩm
$router->get("/product/detail/{id}", "ProductController@detail");

// giỏ hàng
$router->get("/cart", "CartController@index");
$router->post("/cart/add/{id}", "CartController@add");
$router->post("/cart/delete", "CartController@delete");

// đơn hàng
$router->get("/my-orders", "OrderController@index");
$router->post("/orders/place", "OrderController@add");
