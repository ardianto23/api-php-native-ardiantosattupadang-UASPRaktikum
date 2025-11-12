<?php
namespace Src\Controllers;

use Src\Config\Database;
use Src\Helpers\Response;
use Src\Helpers\Jwt;
use PDO;

class AuthController extends BaseController
{
    public function login()
    {
        $input = json_decode(file_get_contents("php://input"), true) ?? [];

        if (empty($input['email']) || empty($input['password'])) {
            return $this->error(422, "Email & password required");
        }

        $db = Database::conn($this->cfg);
        $stmt = $db->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ?");
        $stmt->execute([$input['email']]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($input['password'], $user['password_hash'])) {
            return $this->error(401, "Invalid credentials");
        }

        $payload = [
            "sub"  => $user['id'],
            "name" => $user['name'],
            "role" => $user['role'],
            "iat"  => time(),
            "exp"  => time() + 3600 // Token expire 1 jam
        ];

        $token = Jwt::sign($payload, $this->cfg['app']['jwt_secret']);

        return Response::json([
            "success" => true,
            "token" => $token,
            "user" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email'],
                "role" => $user['role']
            ]
        ]);
    }

    // ✅ Tambahkan method check token
    public function check()
    {
        $auth = \Src\Middlewares\AuthMiddleware::user($this->cfg);

        return Response::json([
            "success" => true,
            "message" => "Token valid",
            "user" => $auth
        ]);
    }
}
