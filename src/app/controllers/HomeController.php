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
}
