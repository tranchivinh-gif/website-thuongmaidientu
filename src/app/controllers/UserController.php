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
        $user = $_SESSION['user'] ?? null;

        $result = $this->userService->getUserById($user["UserID"]);

        if (!$result["success"]) {
            $_SESSION["error"] = $result["message"];

            return $this->redirect("/");
        }

        $this->view(
            "users/profile.php",
            [
                "user" => $user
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

        $result = $this->userService->updateProfile($data);

        $_SESSION[$result["success"] ? "success" : "error"] = $result["message"];

        return $this->redirect("/my-account");
    }
}
