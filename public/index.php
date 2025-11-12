<?php

// === AUTOLOADER ===
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../src/';
    $class = str_replace('Src\\', '', $class);
    $class = str_replace('\\', '/', $class);
    $file = $baseDir . $class . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// === LOAD CONFIG ===
$cfg = require __DIR__ . '/../config/env.php';

use Src\Helpers\Response;
use Src\Middlewares\CorsMiddleware;
use Src\Helpers\Ratelimiter;

// === MIDDLEWARE CORS ===
CorsMiddleware::handle($cfg);

// === RATE LIMITER ===
$key = $_SERVER['HTTP_AUTHORIZATION'] ?? 'ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
if (!Ratelimiter::check($key, 5, 60)) {
    Response::jsonError(429, 'Too Many Requests');
}

// === HANDLE OPTIONS ===
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// === PARSE URI ===
$uri    = strtok($_SERVER['REQUEST_URI'], '?');
$base   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$path   = '/' . trim(str_replace($base, '', $uri), '/');
$method = $_SERVER['REQUEST_METHOD'];

// === ROUTES ===
$routes = [
    ['GET',    '/api/v1/health',           'Src\\Controllers\\HealthController@show'],
    ['GET',    '/api/v1/version',          'Src\\Controllers\\VersionController@show'],

    // Auth
    ['POST',   '/api/v1/auth/login',       'Src\\Controllers\\AuthController@login'],
    ['GET',    '/api/v1/auth/check',       'Src\\Controllers\\AuthController@check'],

    // Users
    ['GET',    '/api/v1/users',            'Src\\Controllers\\UserController@index'],
    ['GET',    '/api/v1/users/{id}',       'Src\\Controllers\\UserController@show'],
    ['POST',   '/api/v1/users',            'Src\\Controllers\\UserController@store'],
    ['PUT',    '/api/v1/users/{id}',       'Src\\Controllers\\UserController@update'],
    ['DELETE', '/api/v1/users/{id}',       'Src\\Controllers\\UserController@destroy'],

    // Upload
    ['POST',   '/api/v1/upload',           'Src\\Controllers\\UploadController@store'],
    ['GET',    '/api/v1/upload',           'Src\\Controllers\\UploadController@index'],
];

// === MATCH ROUTE ===
function matchRoute($routes, $method, $path)
{
    foreach ($routes as $r) {
        [$m, $p, $h] = $r;
        if ($m !== $method) continue;

        $regex = preg_replace('#\{[^/]+\}#', '([\w-]+)', $p);
        if (preg_match('#^' . $regex . '$#', $path, $matches)) {
            array_shift($matches);
            return [$h, $matches];
        }
    }
    return [null, null];
}

[$handler, $params] = matchRoute($routes, $method, $path);

// === ROUTE NOT FOUND ===
if (!$handler) {
    Response::jsonError(404, 'Route not found: ' . $path);
    exit;
}

// === EXECUTE CONTROLLER ===
[$class, $action] = explode('@', $handler);

if (!class_exists($class)) {
    Response::jsonError(404, "Controller not found: $class");
    exit;
}

if (!method_exists($class, $action)) {
    Response::jsonError(404, "Method not found in controller: $action");
    exit;
}

call_user_func_array([new $class($cfg), $action], $params);
