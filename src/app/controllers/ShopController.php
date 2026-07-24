<?php

class ShopController extends BaseController
{
    private $shopService;
    private $productService;

    public function __construct()
    {
        $this->shopService = new ShopService();
        $this->productService = new ProductService();
    }

    public function show($shopID)
    {
        $user = $_SESSION["user"] ?? null;

        $result = $this->shopService->getShopDetail($shopID);
        $products = $this->productService->getAllProductsByShopID($shopID)["data"];

        return $this->view("products/index.php", [
            "user" => $user,
            "leftView" => "shop/detail.php",
            "shopdetail" => $result["success"] ? $result["data"] : [],
            "message" => $result["success"] ? null : $result["message"],
            "products" => $products
        ]);
    }
}
