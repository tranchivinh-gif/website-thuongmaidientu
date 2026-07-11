<?php

class AuthController
{
    public function login()
    {
        $view = "auth/login.php";

        require_once __DIR__ . './../views/layouts/header.php';
        require_once __DIR__ . "./../views/layouts/section.php";
        require_once __DIR__ . './../views/layouts/footer.php';
    }

    public function signup()
    {
        $view = "auth/signup.php";

        require_once __DIR__ . './../views/layouts/header.php';
        require_once __DIR__ . "./../views/layouts/section.php";
        require_once __DIR__ . './../views/layouts/footer.php';
    }
}
