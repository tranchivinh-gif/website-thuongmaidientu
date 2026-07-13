<?php

class CartService
{
    private $cartRepository;
    private $productService;

    public function __construct()
    {
        $this->cartRepository = new CartRepository();
        $this->productService = new ProductService();
    }

    public function getCart($userId)
    {
        $cart = $this->cartRepository->getCart($userId);

        return [
            "success" => $cart !== false,
            "data" => $cart
        ];
    }

    public function getCartDetail($userId)
    {
        $status = $this->getCart($userId);

        if (!$status["success"]) {
            return [
                "success" => false,
                "message" => "Giỏ hàng trống!"
            ];
        }

        return [
            "success" => true,
            "data" => $this->cartRepository->getCartDetail($status["data"]["CartID"])
        ];
    }

    public function createCart($userId)
    {
        $cartid = $this->cartRepository->createCart($userId);

        return [
            "success" => $cartid !== false,
            "cartid" => $cartid
        ];
    }

    public function addCart($userId, $id, $data)
    {
        $status = $this->getCart($userId);

        if (!$status["success"]) {
            $cartid = $this->createCart($userId)["cartid"];
            var_dump($cartid);
        } else {
            $cartid = $status["data"]["CartID"];
        }

        $status1 = $this->cartRepository->addCartItem([
            "CartID" => $cartid,
            "ProductID" => $id,
            "Quantity" => $data["quantity"],
            "Price" =>  $this->productService->getPriceProduct($id)["data"]
        ]);

        if ($status1) {
            return [
                "success" => true,
                "message" => "Thêm thành công"
            ];
        } else {
            return [
                "success" => false,
                "message" => "Thêm thất bại"
            ];
        }
    }
}