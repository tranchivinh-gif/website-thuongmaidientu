<?php

spl_autoload_register(function ($class) {

    $folders = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/services/',
        __DIR__ . '/../app/repositories/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/helpers/',
        __DIR__ . '/../app/middlewares/',
        __DIR__ . '/../app/exceptions/',
        __DIR__ . '/../app/controllers/api/',

    ];

    foreach ($folders as $folder) {
        $file = $folder . $class . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
