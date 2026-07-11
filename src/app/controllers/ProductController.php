<?php

class ProductController
{
    public function index()
    {
        $view = "products/index.php";

        require_once __DIR__ . './../views/layouts/header.php';
        require_once __DIR__ . './../views/layouts/section.php';
        require_once __DIR__ . './../views/layouts/footer.php';
    }

    public function search()
    {
        $keyword = $_GET['txtsearch'] ?? '';
        echo $keyword;
    }
}
