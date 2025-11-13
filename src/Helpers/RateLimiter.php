<?php

namespace Src\Helpers;

class RateLimiter
{
    public static function check($key, $limit = 10, $seconds = 60)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $now = time();

        if (!isset($_SESSION['rate_limit'][$key])) {
            $_SESSION['rate_limit'][$key] = [
                'count' => 0,
                'time' => $now
            ];
        }

        $data = &$_SESSION['rate_limit'][$key];

        if ($now - $data['time'] > $seconds) {
            $data['count'] = 0;
            $data['time'] = $now;
        }

        if ($data['count'] >= $limit) {
            return false;
        }

        $data['count']++;
        return true;
    }
}
