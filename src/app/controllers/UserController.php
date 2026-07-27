<?php

class UserController extends BaseController
{
    private $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function index()
    {
        $user = $_SESSION["user"] ?? null;

        $result = $this->userService->getUserById($user["UserID"]);

        $error = $_SESSION["error"] ?? "";
        unset($_SESSION["error"]);

        if (!$result["success"]) {
            $_SESSION["error"] = $result["message"];
            return $this->redirect("/");
        }

        $this->view(
            "users/profile.php",
            [
                "error" => $error,
                "user" => $result["data"]->toArray()
            ]
        );
    }

    public function update()
    {
        $data = [
            "UserID"   => $_SESSION["user"]["UserID"],
            "Phone"    => $_POST["txtphone"],
            "Address"  => $_POST["txtaddress"],
            "OldImage" => $_POST["oldImage"],
            "Image"    => $_FILES["image"]
        ];

        try {
            $result = $this->userService->updateProfile($data);
        } catch (UploadException $e) {
            $_SESSION["error"] = $e->getMessage();

            return $this->redirect("/my-account");
        }

        $_SESSION[$result["success"] ? "success" : "error"] = $result["message"];

        return $this->redirect("/my-account");
    }
}
