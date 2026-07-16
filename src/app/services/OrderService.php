<?php

class OrderService
{
    private $orderRepository;

    public function __construct()
    {
        $this->orderRepository = new OrderRepository();
    }

    public function getUserOrders($userid)
    {
        $userorders = $this->orderRepository->getUserOrders($userid);

        if ($userorders) {
            return [
                "success" => true,
                "data" => $userorders
            ];
        }

        return [
            "success" => false
        ];
    }

    public function getUserOrderDetails($userid)
    {
        $userorders = $this->getUserOrders($userid);

        if ($userorders["success"]) {

            $orderdetails = $this->orderRepository->getUserOrderDetails(array_column($userorders["data"], "OrderID"));

            if ($orderdetails) {
                return [
                    "success" => true,
                    "data" => $orderdetails
                ];
            }

            return [
                "success" => false,
                "message" => "không có đơn hàng"
            ];
        }
        return [
            "success" => false,
            "message" => "không có đơn hàng"
        ];
    }
}
