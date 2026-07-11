<?php

class ProductController extends BaseController
{
    public function index()
    {
        $user = $_SESSION['user'] ?? null;

        $this->view(
            "products/index.php",
            ["user" => $user]
        );
    }

    public function search()
    {
        $keyword = $_GET['txtsearch'] ?? '';
        echo $keyword;
    }
}
