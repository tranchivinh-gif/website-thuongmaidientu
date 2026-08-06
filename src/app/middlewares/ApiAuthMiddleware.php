<?php

class ApiAuthMiddleware
{
    public function handle()
    {
        $user = JwtHelper::getUserFromRequest();

        if (!$user) {
            http_response_code(401);

            echo json_encode([
                "success" => false,
                "message" => "Unauthorized"
            ]);

            exit;
        }

        $_SERVER["AUTH_USER"] = $user;
    }
}
