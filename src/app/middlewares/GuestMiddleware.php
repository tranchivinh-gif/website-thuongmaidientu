<?php

class GuestMiddleware
{
    public function handle()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /');
            exit;
        }
    }
}
