<?php
$api_contract = [
    [
        "endpoint" => "/api/v1/health",
        "method" => "GET",
        "description" => "Cek status API",
        "request_body" => [],
        "response" => [
            "status" => "ok",
            "time" => "ISO8601 timestamp"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/version",
        "method" => "GET",
        "description" => "Menampilkan versi API saat ini",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "Version info"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/auth/login",
        "method" => "POST",
        "description" => "Autentikasi user menggunakan email dan password",
        "request_body" => [
            "email" => "string",
            "password" => "string"
        ],
        "response" => [
            "status" => "success",
            "token" => "JWT token string"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/auth/check",
        "method" => "GET",
        "description" => "Cek validitas token user",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "user" => "User data"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "GET",
        "description" => "Menampilkan daftar semua user",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "Array of users"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "GET",
        "description" => "Menampilkan data user berdasarkan ID",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "User data by ID"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "POST",
        "description" => "Tambah data user baru",
        "request_body" => [
            "username" => "string",
            "email" => "string",
            "password" => "string"
        ],
        "response" => [
            "status" => "success",
            "data" => "Data user baru ditambahkan"
        ],
        "status_code" => 201,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "PUT",
        "description" => "Edit data user berdasarkan ID",
        "request_body" => [
            "username" => "string (optional)",
            "email" => "string (optional)",
            "password" => "string (optional)"
        ],
        "response" => [
            "status" => "success",
            "data" => "Data user terbaru"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "DELETE",
        "description" => "Hapus user berdasarkan ID",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "User berhasil dihapus"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/upload",
        "method" => "POST",
        "description" => "Upload file",
        "request_body" => [
            "file" => "binary file"
        ],
        "response" => [
            "status" => "success",
            "data" => "Informasi file yang diupload"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/upload",
        "method" => "GET",
        "description" => "Daftar file yang sudah diupload",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "Array of uploaded files"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/upload/{id}",
        "method" => "DELETE",
        "description" => "Hapus file berdasarkan ID",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "File berhasil dihapus"
        ],
        "status_code" => 200,
        "version" => "v1"
    ]
];

header('Content-Type: application/json');
echo json_encode($api_contract, JSON_PRETTY_PRINT);
