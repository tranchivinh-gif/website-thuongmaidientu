<?php

class AuthController extends BaseController
{
    public function login()
    {
        $this->view("auth/login.php");
    }

    public function handleLogin()
    {
        $authService = new AuthService();

        $user = $authService->login(
            $_POST["txtemail"],
            $_POST["txtpassword"]
        );

        if ($user) {
            $_SESSION["user"] = $user;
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
        $authService = new AuthService();

        $status = $authService->signup($_POST);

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
