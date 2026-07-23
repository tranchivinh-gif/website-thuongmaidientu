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

        $message = $_SESSION["message"] ?? "";
        unset($_SESSION["message"]);

        if ($userorderdetails["success"]) {
            return $this->view(
                "order/index.php",
                [
                    "user" => $user,
                    "messageUpdate" => $message,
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

    public function addOrder()
    {
        $user = $_SESSION["user"] ?? null;

        if ($user["Address"] == "" || $user["Phone"] == "") {
            $_SESSION["error"] = "Cần cập nhật địa chỉ và số điện thoại đầy đủ";
            $this->redirect("/my-account");
        }

        if (empty($_POST["selected"])) {
            $_SESSION["error"] = "Vui lòng chọn ít nhất một sản phẩm để đặt hàng.";
            $this->redirect("/cart");
        }

        $result = $this->orderService->createNewOrder($user["UserID"], $user["Address"], $_POST);

        if ($result["success"]) {
            $_SESSION["success"] = "Đặt hàng thành công.";
        } else {
            $_SESSION["error"] = $result["message"];
        }

        $this->redirect("/my-orders");
    }


    public function manageOrders()
    {
        $user = $_SESSION["user"] ?? null;

        $result = $this->orderService->getOrderDetailsOfShop(
            $user["UserID"],
            $user["RoleID"]
        );

        $message = $_SESSION["message"] ?? "";
        unset($_SESSION["message"]);

        $this->view(
            "order/manage.php",
            [
                "userorderdetails" => $result["data"] ?? [],
                "message" => $result["message"] ?? "",
                "messageUpdate" => $message,
                "user" => $user
            ]
        );
    }

    public function changeStatusByManager()
    {
        $_SESSION["message"] = $this->orderService->updateStatusOfOrderDetailByManager($_POST["orderid"], $_POST["productid"], $_POST["status"], $_POST["oldStatus"])["message"];

        $this->redirect("/manage-orders");
    }

    public function updateStatusOfOrderDetailByByUser()
    {
        $_SESSION["message"] = $this->orderService->updateStatusOfOrderDetailByByUser($_POST["orderid"], $_POST["productid"], $_POST["status"], $_POST["oldStatus"])["message"];

        $this->redirect("/my-orders");
    }
}
