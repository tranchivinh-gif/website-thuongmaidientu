<?php

class OrderService
{
    private $orderRepository;
    private $productService;
    private $cartService;
    private $shopService;
    private $paymentService;
    private $customerRequestService;

    public function __construct()
    {
        $this->orderRepository = new OrderRepository();
        $this->productService = new ProductService();
        $this->cartService = new CartService();
        $this->shopService = new ShopService();
        $this->paymentService = new PaymentService();
        $this->customerRequestService = new CustomerRequestService();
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

        if ($data["paymentMethod"] == "cash") {
            $paymentdate = null;
            $statusofpayment = "pending";
        } else {
            $paymentdate = $orderData["OrderDate"];
            $statusofpayment = "completed";
        }

        $dataOfPayment = [
            "OrderID" => $orderID,
            "PaymentMethod" => $data["paymentMethod"],
            "Amount" => $orderData["Total"],
            "PaymentDate" => $paymentdate,
            "Status" => $statusofpayment
        ];

        $paymentID = $this->paymentService->createNewPayment($dataOfPayment);

        if (!$paymentID) {
            return [
                "success" => false,
                "message" => "Tạo thanh toán thất bại."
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

    public function getOrderDetailsOfShop($userid, $roleid)
    {
        $shopid = $this->shopService->getShopIdByUserId($userid, $roleid);

        $orderDetails = $this->orderRepository->getOrderDetailsOfShop($shopid);

        if (!empty($orderDetails)) {
            return [
                "success" => true,
                "data" => $orderDetails
            ];
        }

        return [
            "success" => false,
            "message" => "Không có đơn hàng nào."
        ];
    }

    public function updateStatusOfOrderDetailByManager($orderid, $productid, $status, $oldstatus)
    {
        $result = $this->orderRepository->updateStatusOfOrderDetailByManager($orderid, $productid, $status, $oldstatus);

        return [
            "success" => $result,
            "message" => $result
                ? "Cập nhật trạng thái thành công."
                : OrderHelper::renderUpdateStatusFailedMessage($oldstatus, 4)
        ];
    }

    public function updateStatusOfOrderDetailByByUser($orderid, $productid, $status, $oldstatus)
    {
        $result = $this->orderRepository->updateStatusOfOrderDetailByByUser($orderid, $productid, $status, $oldstatus);

        return [
            "success" => $result,
            "message" => $result
                ? "Cập nhật trạng thái thành công."
                : OrderHelper::renderUpdateStatusFailedMessage($oldstatus, 3)
        ];
    }

    public function createCustomerRequest($data)
    {
        $data["Image"] = UploadHelper::uploadImage(
            $data["Image"],
            "requets",
        );

        if ($data["Image"]["success"] === false) {
            return [
                "success" => false,
                "message" => "Upload ảnh thất bại!"
            ];
        }

        $data["Image"] = $data["Image"]["data"];

        $result = $this->customerRequestService->createCustomerRequest($data);

        return [
            "success" => $result["success"] !== false,
            "message" => $result["message"],
            "customerRequestID" => $result["customerRequestID"]
        ];
    }
}
