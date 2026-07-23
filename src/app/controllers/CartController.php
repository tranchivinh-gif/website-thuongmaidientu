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

        $_SESSION["success"] = $status["message"];

        $this->redirect("/cart");
    }

    public function delete()
    {
        $status = $this->cartService->deleteCartItem($_POST["cartID"], array_keys($_POST["selected"]));

        $_SESSION["success"] = $status["message"];

        $this->redirect("/cart");
    }
}
