<?php

class CartService
{
    private $cartRepository;

    public function __construct()
    {
        $this->cartRepository = new CartRepository();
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
}