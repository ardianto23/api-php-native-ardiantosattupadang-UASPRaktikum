<?php

namespace Src\Middlewares;

use Src\Helpers\Response;
use Src\Helpers\Jwt;

class AuthMiddleware
{
    public static function user(array $cfg)
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (!preg_match('/Bearer\s+(.*)/', $header, $matches)) {
            Response::jsonError(401, 'Missing token');
        }

        $token = $matches[1];
        $payload = Jwt::verify($token, $cfg['app']['jwt_secret']);

        if (!$payload) {
            Response::jsonError(401, 'Invalid or expired token');
        }

        return $payload;
    }

    public static function admin(array $cfg)
    {
        $payload = self::user($cfg);

        if (($payload['role'] ?? 'user') !== 'admin') {
            Response::jsonError(403, 'Forbidden — Admin only');
        }

        return $payload;
    }
}
