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

    public function show($id)
    {
        $result = $this->productService->getProductDetail($id);

        return $this->json(
            $result,
            $result['success'] ? 200 : 404
        );
    }

    public function store()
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

    public function update($productid)
    {
        $data = [
            "ProductID"   => $productid,
            "CategoryID"  => $_POST["categoryId"] ?? null,
            "ProductName" => $_POST["productName"] ?? null,
            "Price"       => $_POST["price"] ?? null,
            "Discount"    => $_POST["discount"] ?? null,
            "Description" => $_POST["description"] ?? null,
            "Stock"       => $_POST["stock"] ?? null,
            "Status"      => $_POST["status"] ?? null,
            "Image"       => $_FILES["image"] ?? null
        ];

        try {
            $result = $this->productService->editProductAPI($data);
        } catch (UploadException $e) {
            return $this->json([
                "success" => false,
                "message" => $e->getMessage()
            ], 500);
        }

        return $this->json(
            $result,
            $result["success"] ? 200 : 400
        );
    }

    public function delete($productid)
    {
        $result = $this->productService->deleteProduct($productid);

        return $this->json(
            $result,
            $result["success"] ? 200 : 400
        );
    }
}
