<?php

// sản phẩm
$router->get('/api/products', 'ApiProductController@index');

$router->get("/api/products/{id:int}", "ApiProductController@detail");

$router->post('/api/products', 'ApiProductController@add');

$router->put('/api/products/{id:int}', 'ApiProductController@add');
