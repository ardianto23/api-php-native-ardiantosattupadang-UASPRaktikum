<?php
namespace Src\Helpers;

class Jwt
{
    // Fungsi untuk encoding base64 URL-safe
    public static function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // Membuat JWT token
    public static function sign(array $payload, string $secret, string $alg = 'HS256'): string
    {
        $header = ['typ' => 'JWT', 'alg' => $alg];

        $segments = [
            self::base64url(json_encode($header)),
            self::base64url(json_encode($payload))
        ];

        $signature = hash_hmac('sha256', implode('.', $segments), $secret, true);
        $segments[] = self::base64url($signature);

        return implode('.', $segments);
    }

    // Verifikasi JWT token
    public static function verify(string $jwt, string $secret): ?array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return null;
        }

        [$header64, $payload64, $signature64] = $parts;

        $checkSignature = self::base64url(
            hash_hmac('sha256', "$header64.$payload64", $secret, true)
        );

        if (!hash_equals($checkSignature, $signature64)) {
            return null;
        }

        $payload = json_decode(base64_decode(strtr($payload64, '-_', '+/')), true);

        // Cek apakah token sudah kadaluarsa
        if (isset($payload['exp']) && time() > $payload['exp']) {
            return null;
        }

        return $payload;
    }
}
