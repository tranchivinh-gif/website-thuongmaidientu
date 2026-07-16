<?php

class OrderController extends BaseController
{
    private $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
    }

    public function index()
    {
        $user = $_SESSION['user'] ?? null;

        $userorderdetails = $this->orderService->getUserOrderDetails($user["UserID"]);

        if ($userorderdetails["success"]) {
            return $this->view(
                "order/index.php",
                [
                    "user" => $user,
                    "userorderdetails" => $userorderdetails["data"]
                ]
            );
        }
        return  $this->view(
            "order/index.php",
            [
                "user" => $user,
                "userorderdetails" => null,
                "error" => $userorderdetails["message"]
            ]
        );
    }

    public function add()
    {
        $user = $_SESSION['user'] ?? null;
    }
}
