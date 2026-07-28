<?php

class AuthController extends BaseController
{
    private $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login()
    {
        $this->view("auth/login.php");
    }

    public function handleLogin()
    {
        $result = $this->authService->login(
            $_POST["txtemail"],
            $_POST["txtpassword"]
        );

        if (!$result) {
            return $this->view(
                "auth/login.php",
                ["error" => "Email hoặc mật khẩu không đúng"]
            );
        }

        $user = $result["user"];

        $this->authService->updateLoginCount($user);

        $_SESSION["user"] = $user->toArray();

        if ($result["needSetupShop"]) {

            $_SESSION["success"] = "Đăng nhập thành công, vui lòng thiết lập cửa hàng của bạn!";

            return $this->redirect("/setup/shop");
        }

        $_SESSION["success"] = "Đăng nhập thành công";

        return $this->redirect("/");
    }

    public function signup()
    {
        $this->view("auth/signup.php");
    }

    public function handleSignup()
    {
        $status = $this->authService->signup($_POST);

        if ($status["success"]) {

            $this->view(
                "auth/login.php",
                ["success" => $status["message"]]
            );
        } else {
            $this->view(
                "auth/signup.php",
                ["error" => $status["message"]]
            );
        }
    }
}
