<?php

class ApiProductController
{
    private $productService;

    public function __construct()
    {
        $this->productService = new ProductService();
    }

    public function index()
    {

        $result = $this->productService->getAllProducts();

        header('Content-Type: application/json');

        if ($result['success']) {
            http_response_code(200);
        } else {
            http_response_code(500);
        }

        echo json_encode($result);
    }

    public function detail($id)
    {
        $result = $this->productService->getProductDetail($id);

        header('Content-Type: application/json');

        if ($result['success']) {
            http_response_code(200);
        } else {
            http_response_code(404);
        }

        echo json_encode($result);
    }

    public function add()
    {
        $user = [
            "UserID" => 2,
            "RoleID" => 2
        ];

        $data = [
            "categoryId"  => $_POST["categoryId"] ?? null,
            "productName" => $_POST["productName"] ?? null,
            "price"       => $_POST["price"] ?? null,
            "discount"    => $_POST["discount"] ?? null,
            "description" => $_POST["description"] ?? null,
            "stock"       => $_POST["stock"] ?? null,
            "status"      => $_POST["status"] ?? null,
            "image" => $_FILES["image"],
        ];

        try {
            $result = $this->productService->addProduct(
                $user["UserID"],
                $user["RoleID"],
                $data
            );
        } catch (UploadException $e) {
            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);

            return;
        }

        http_response_code($result["success"] ? 201 : 400);

        header("Content-Type: application/json");

        echo json_encode($result);
    }
}
