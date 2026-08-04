<?php

class ApiRoleMiddleware
{
    public function handle($roles = [])
    {
        $user = $_SERVER["AUTH_USER"] ?? null;

        if (!$user || !in_array($user->RoleID, $roles)) {
            http_response_code(403);

            header('Content-Type: application/json; charset=UTF-8');

            echo json_encode([
                "success" => false,
                "message" => "Forbidden."
            ]);

            exit;
        }
    }
}
