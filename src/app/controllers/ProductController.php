<?php

class ProductController extends BaseController
{
    private $productService;

    public function __construct()
    {
        $this->productService = new ProductService();
    }

    public function index()
    {
        $user = $_SESSION['user'] ?? null;
        $products = $this->productService->getAllProducts();

        $this->view(
            "products/index.php",
            [
                "user" => $user,
                "products" => $products
            ]
        );
    }

    public function search()
    {
        $keyword = $_GET['txtsearch'] ?? '';
        echo $keyword;
    }
}
