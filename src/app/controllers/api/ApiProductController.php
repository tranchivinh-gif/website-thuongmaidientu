<?php

class ApiProductController extends BaseApiController
{
    private $productService;

    public function __construct()
    {
        $this->productService = new ProductService();
    }

    public function index()
    {
        $result = $this->productService->getAllProducts();

        return $this->json(
            $result,
            $result['success'] ? 200 : 500
        );
    }

    public function detail($id)
    {
        $result = $this->productService->getProductDetail($id);

        return $this->json(
            $result,
            $result['success'] ? 200 : 404
        );
    }

    public function add()
    {
        $user = $_SERVER["AUTH_USER"];

        $data = [
            "categoryId"  => $_POST["categoryId"] ?? null,
            "productName" => $_POST["productName"] ?? null,
            "price"       => $_POST["price"] ?? null,
            "discount"    => $_POST["discount"] ?? null,
            "description" => $_POST["description"] ?? null,
            "stock"       => $_POST["stock"] ?? null,
            "status"      => $_POST["status"] ?? null,
            "image"       => $_FILES["image"] ?? null,
        ];

        try {
            $result = $this->productService->addProduct(
                $user->UserID,
                $user->RoleID,
                $data
            );
        } catch (UploadException $e) {
            return $this->json([
                "success" => false,
                "message" => $e->getMessage()
            ], 500);
        }

        return $this->json(
            $result,
            $result["success"] ? 201 : 400
        );
    }
}
