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

        $errorRequest = $_SESSION["error"] ?? "";
        unset($_SESSION["error"]);

        $messageRequest = $_SESSION["messageRequest"] ?? "";
        unset($_SESSION["messageRequest"]);


        if ($userorderdetails["success"]) {
            return $this->view(
                "order/index.php",
                [
                    "user" => $user,
                    "messageUpdate" => $message,
                    "userorderdetails" => $userorderdetails["data"],
                    "errorRequest" => $errorRequest,
                    "messageRequest" => $messageRequest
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

        $messageHandleRequest = $_SESSION["messageHandleRequest"] ?? "";
        unset($_SESSION["messageHandleRequest"]);

        $this->view(
            "order/manage.php",
            [
                "userorderdetails" => $result["data"] ?? [],
                "message" => $result["message"] ?? "",
                "messageUpdate" => $message,
                "user" => $user,
                "messageHandleRequest" => $messageHandleRequest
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


    public function formReturn()
    {
        $user = $_SESSION['user'] ?? null;

        $this->view(
            "order/formreturn.php",
            [
                "orderid" => $_POST["orderid"],
                "productid" => $_POST["productid"],
                "status" => $_POST["status"],
                "oldStatus" => $_POST["oldStatus"],
                "user" => $user
            ]
        );
    }


    public function returnOrder()
    {
        $user = $_SESSION['user'] ?? null;

        $result = $this->orderService->createCustomerRequest([
            "UserID" => $user["UserID"],
            "OrderID" => $_POST["orderid"],
            "ProductID" => $_POST["productid"],
            "Title" => "Hoàn hàng",
            "Content" => $_POST["txtcontent"],
            "Image" => $_FILES["txtimg"],
        ]);

        if ($result["success"]) {

            $this->orderService->updateStatusOfOrderDetailByByUser($_POST["orderid"], $_POST["productid"], $_POST["status"], $_POST["oldStatus"]);

            $_SESSION["messageRequest"] = $result["message"];

            $this->redirect("/my-orders");
        }

        $_SESSION["error"] = $result["message"];

        $this->redirect("/my-orders");
    }
}
