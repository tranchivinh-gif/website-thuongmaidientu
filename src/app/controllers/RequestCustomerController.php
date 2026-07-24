<?php

class RequestCustomerController extends BaseController
{
    private $customerRequestService;

    public function __construct()
    {
        $this->customerRequestService = new CustomerRequestService();
    }

    public function index()
    {
        $user = $_SESSION['user'] ?? null;

        $request = $this->customerRequestService->getRequestByRequestID(intval($_POST["requestid"]));

        if ($request["success"]) {
            return $this->view(
                "request/index.php",
                [
                    "user" => $user,
                    "request" => $request["data"]
                ]
            );
        }

        return $this->view(
            "request/index.php",
            [
                "user" => $user,
                "request" => null,
                "error" => $request["message"]
            ]
        );
    }

    public function handleRequest($RequestID)
    {
        $result = $this->customerRequestService->updateStatusOfRequest($RequestID, $_POST["status"]);

        $_SESSION["messageHandleRequest"] = $result["message"];

        $this->redirect("/manage-orders");
    }
}
