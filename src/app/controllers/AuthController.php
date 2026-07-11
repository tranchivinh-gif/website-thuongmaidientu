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
}
