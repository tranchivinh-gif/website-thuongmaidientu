<?php

session_start();

require_once __DIR__ . './../vendor/autoload.php';

// tự động require các controller chưa được định nghĩa
require_once __DIR__ . "/config/autoload.php";

// gọi router
require_once __DIR__ . "/routers/Router.php";
$router = new Router();

// xem bảng router
require_once __DIR__ . "/routers/web.php";

// xem bảng api
require_once __DIR__ . "/routers/api.php";

// gọi controller và method
$router->dispatch($_SERVER["REQUEST_URI"], $_SERVER["REQUEST_METHOD"]);
