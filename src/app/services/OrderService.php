<?php

class OrderService
{
    private $orderRepository;
    private $productService;
    private $cartService;


    public function __construct()
    {
        $this->orderRepository = new OrderRepository();
        $this->productService = new ProductService();
        $this->cartService = new CartService();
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

        if (!$userorders["success"]) {
            return [
                "success" => false,
                "message" => "Không có đơn hàng"
            ];
        }

        $orderdetails = $this->orderRepository->getUserOrderDetails(
            array_column($userorders["data"], "OrderID")
        );

        foreach ($orderdetails as &$orderdetail) {
            $orderdetail["Total"] = $orderdetail["Quantity"] *
                ($orderdetail["Discount"] > 0 ? $orderdetail["Discount"] : $orderdetail["UnitPrice"]);
        }

        return [
            "success" => true,
            "data" => $orderdetails
        ];
    }

    public function createNewOrder($userid, $address, $data)
    {
        $orderData = [
            "OrderDate" => date("Y-m-d H:i:s"),
            "Total" => str_replace([" VNĐ", ","], "", $data["totalPrice"]),
            "ShippingAddress" => $address,
            "Note" => $data["txtnote"] ?? ""
        ];

        $orderID = $this->orderRepository->createNewOrder($userid, $orderData);

        if (!$orderID) {
            return [
                "success" => false,
                "message" => "Đặt hàng thất bại."
            ];
        }

        $productIds = array_keys($data["selected"]);

        $products = $this->productService
            ->getPriceProducts($productIds)["data"];

        $productMap = [];
        foreach ($products as $product) {
            $productMap[$product["ProductID"]] = $product;
        }

        $updateItems = [];

        foreach ($productIds as $productID) {

            $quantity = $data["quantity"][$productID];

            $item = [
                "ProductID" => $productID,
                "Quantity" => $quantity,
                "UnitPrice" => $productMap[$productID]["Price"],
                "Discount" => $productMap[$productID]["Discount"]
            ];

            $this->orderRepository->addItemToOrderDetail($orderID, $item);

            $updateItems[] = [
                "ProductID" => $productID,
                "Quantity" => $quantity
            ];
        }

        $this->productService->updateQuantityOfProduct($updateItems);

        $this->cartService->removeCartItems($data["cartID"], $productIds);

        return [
            "success" => true,
            "message" => "Đặt hàng thành công.",
            "data" => $orderID
        ];
    }
}
