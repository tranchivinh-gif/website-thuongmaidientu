<?php

class HomeController
{
    public function index()
    {
        $user = $_SESSION['user'] ?? null;
        $view = "home.php";

        require_once __DIR__ . './../views/layouts/header.php';
        require_once __DIR__ . './../views/layouts/section.php';
        require_once __DIR__ . './../views/layouts/footer.php';
    }
}
