<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    private const ALGORITHM = "HS256";

    private static function getSecretKey(): string
    {
        $config = require __DIR__ . '/../../config/jwt.php';

        if (empty($config['secret_key'])) {
            throw new RuntimeException('JWT secret key is not configured.');
        }

        return $config['secret_key'];
    }

    public static function generateToken(array $payload): string
    {
        $payload["iat"] = time();
        $payload["exp"] = time() + 86400;

        return JWT::encode(
            $payload,
            self::getSecretKey(),
            self::ALGORITHM
        );
    }

    public static function verifyToken(string $token)
    {
        return JWT::decode(
            $token,
            new Key(
                self::getSecretKey(),
                self::ALGORITHM
            )
        );
    }

    public static function getUserFromRequest()
    {
        try {
            $headers = getallheaders();

            $authHeader = $headers["Authorization"] ?? "";

            if (!str_starts_with($authHeader, "Bearer ")) {
                return null;
            }

            $token = substr($authHeader, 7);

            return self::verifyToken($token);
        } catch (Exception $e) {
            return null;
        }
    }
}
