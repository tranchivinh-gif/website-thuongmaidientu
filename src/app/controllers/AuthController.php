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
        $user = $this->authService->login(
            $_POST["txtemail"],
            $_POST["txtpassword"]
        );

        if ($user) {
            $this->authService->updateLoginCount($user);

            $_SESSION["user"] = $user->toArray();

            $_SESSION["success"] = "Đăng nhập thành công";

            $this->redirect("/");
        } else {
            $this->view(
                "auth/login.php",
                ["error" => "Email hoặc mật khẩu không đúng"]
            );
        }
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
