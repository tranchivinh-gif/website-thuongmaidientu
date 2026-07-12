<?php

class HomeController extends BaseController
{
    public function index()
    {
        $user = $_SESSION['user'] ?? null;

        $this->view(
            "home.php",
            ["user" => $user]
        );
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        $this->redirect("/");
    }
}
