<?php

class ProductService
{
    private $productRepository;

    public function __construct()
    {
        $this->productRepository = new ProductRepository();
    }

    public function getAllProducts()
    {
        return [
            "success" => true,
            "data" => $this->productRepository->getAllProducts()
        ];
    }

    public function getProductDetail($id)
    {
        $product = $this->productRepository->getProductDetail($id);

        if ($product) {
            return [
                "success" => true,
                "data" => $product
            ];
        }

        return [
            "success" => false,
            "message" => "Không tìm thấy sản phẩm"
        ];
    }
}
