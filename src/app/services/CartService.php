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

    public function addCart($userId, $productid, $data)
    {
        $status = $this->getCart($userId);
        $price = $this->productService->getPriceProduct($productid)["data"];

        if (!$status["success"]) {
            // Chưa có giỏ hàng
            $cartid = $this->createCart($userId)["cartid"];

            $status1 = $this->cartRepository->addCartItem([
                "CartID" => $cartid,
                "ProductID" => $productid,
                "Quantity" => $data["quantity"],
                "Price" => $price
            ]);
        } else {
            // Đã có giỏ hàng
            $cartid = $status["data"]["CartID"];

            if ($this->cartRepository->getProductIdInCartDetail($cartid, $productid)) {
                $status1 = $this->cartRepository->updateQuantityOfProduct(
                    $cartid,
                    $productid,
                    $data["quantity"]
                );
            } else {
                $status1 = $this->cartRepository->addCartItem([
                    "CartID" => $cartid,
                    "ProductID" => $productid,
                    "Quantity" => $data["quantity"],
                    "Price" => $price
                ]);
            }
        }

        return [
            "success" => $status1,
            "message" => $status1 ? "Thêm thành công" : "Thêm thất bại"
        ];
    }

    public function deleteCartItem($cartid, $productIds)
    {
        if (!$this->cartRepository->deleteCartItem($cartid, $productIds)) {
            return [
                "success" => false,
                "message" => "Xóa thất bại"
            ];
        }

        if (!$this->hasCartItems($cartid)) {
            if (!$this->deleteCart($cartid)) {
                return [
                    "success" => false,
                    "message" => "Xóa thất bại"
                ];
            }
        }

        return [
            "success" => true,
            "message" => "Xóa thành công"
        ];
    }

    public function hasCartItems($cartid)
    {
        return $this->cartRepository->hasCartItems($cartid);
    }

    public function deleteCart($cartid)
    {
        return $this->cartRepository->deleteCart($cartid);
    }

    public function removeCartItems($cartid, $productIds)
    {
        if (!$this->cartRepository->deleteCartItem($cartid, $productIds)) {
            return false;
        }

        if (!$this->hasCartItems($cartid)) {
            if (!$this->deleteCart($cartid)) {
                return false;
            }
        }

        return true;
    }
}
