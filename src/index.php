<?php

session_start();

require_once __DIR__ . "/config/autoload.php";

require_once __DIR__ . "/routers/Router.php";
$router = new Router();

require_once __DIR__ . "/routers/web.php";

$router->dispatch($_SERVER["REQUEST_URI"], $_SERVER["REQUEST_METHOD"]);
