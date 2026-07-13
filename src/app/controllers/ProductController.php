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
                "products" => $products['data']
            ]
        );
    }

    public function search()
    {
        $keyword = $_GET['txtsearch'] ?? '';
        echo $keyword;
    }

    public function detail($id)
    {
        $user = $_SESSION['user'] ?? null;

        $status = $this->productService->getProductDetail($id);

        if ($status["success"]) {
            $this->view(
                "products/detail.php",
                [
                    "user" => $user,
                    "product" => $status["data"]
                ]
            );
        } else {
            $this->redirect("/products");
        }
    }
}
