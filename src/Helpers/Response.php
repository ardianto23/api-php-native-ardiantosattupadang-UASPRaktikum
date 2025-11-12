<?php
namespace Src\Helpers;

class Response
{
    public static function json($data = [], $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data'    => $data
        ]);
        exit;
    }

    public static function jsonError($code, $msg, $errors = [])
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $msg,
                'errors' => $errors
            ]
        ]);
        exit;
    }
}
