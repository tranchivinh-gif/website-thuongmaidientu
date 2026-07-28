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

    public function setUpShop()
    {
        $message = $_SESSION["success"] ?? "";
        unset($_SESSION["success"]);

        $this->view(
            "auth/shop.php",
            ["message" => $message]
        );
    }

    public function createShop()
    {
        $user = $_SESSION["user"] ?? null;

        try {
            $result = $this->shopService->createNewShop([
                "ownerId" => $user["UserID"],
                "shopName" => $_POST["shopName"],
                "description" => $_POST["description"],
                "logo" => $_FILES["logo"]
            ]);
        } catch (UploadException $e) {

            $_SESSION["message"] = $e->getMessage();

            return $this->redirect("/manage-products");
        }

        $this->view(
            "products/manage.php",
            [
                "message" => $result["message"]
            ]
        );
    }
}
