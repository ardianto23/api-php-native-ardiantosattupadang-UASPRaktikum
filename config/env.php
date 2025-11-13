<?php
return [
    'db' => [
        'dsn'  => 'mysql:host=127.0.0.1;dbname=apiphp;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
    ],

    'app' => [
        'env'             => 'local',
        'debug'           => true,
        'base_url'        => 'http://localhost/api-php-native-ardiantosattupadang/public',
        'jwt_secret'      => 'ardianto_sattu_padang29122005899  _>=32_chars',
        'allowed_origins' => [
            'http://localhost:3000',
            'http://localhost',
        ],
    ],
];
