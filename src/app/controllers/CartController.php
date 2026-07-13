<?php

class CartController extends BaseController
{
    private $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    public function index()
    {
        $user = $_SESSION['user'] ?? null;

        $cart = $this->cartService->getCartDetail($user["UserID"]);

        if (!$cart["success"]) {
            return $this->view(
                "cart/index.php",
                [
                    "user" => $user,
                    "cart" => [],
                    "error" => $cart["message"]
                ]
            );
        }
        $this->view(
            "cart/index.php",
            [
                "user" => $user,
                "cart" => $cart["data"]
            ]
        );
    }

    public function add($id)
    {
        $user = $_SESSION['user'] ?? null;

        $status = $this->cartService->addCart($user["UserID"], $id, $_POST);

        if ($status["success"]) {
            $this->redirect("/cart");
        } else {

            $this->redirect("/cart");
        }
    }
}