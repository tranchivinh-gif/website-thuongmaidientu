<?php

// home mặc định
$router->get('/', 'HomeController@index');

// đăng nhập
$router->get('/login', 'AuthController@login');

// đăng ký
$router->get('/signup', 'AuthController@signup');

// sản phẩm
$router->get('/products', 'ProductController@index');

// tìm kiếm sản phẩm
$router->get('/search', 'ProductController@search');
