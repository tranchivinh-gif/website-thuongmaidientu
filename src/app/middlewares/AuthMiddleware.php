<?php

class AuthMiddleware
{
    public function handle($roles = [])
    {
        if (!isset($_SESSION["user"])) {
            header("Location: /login");
            exit;
        }

        if (!empty($roles) && !in_array($_SESSION["user"]["RoleID"], $roles)) {
            header("Location: /");
            exit;
        }
    }
}
