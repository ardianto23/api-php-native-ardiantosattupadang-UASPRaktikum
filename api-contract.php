<?php
$api_contract = [
    [
        "endpoint" => "/api/v1/auth/login",
        "method" => "POST",
        "autentikasi" => "Tidak perlu",
        "description" => "Autentikasi user menggunakan email dan password",
        "param_body" => [
            "email" => "string",
            "password" => "string"
        ],
        "response_200" => [
            "status" => "success",
            "token" => "string"
        ]
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "GET",
        "autentikasi" => "Wajib",
        "description" => "Menampilkan daftar semua user",
        "param_body" => [
            "page" => "integer (opsional)",
            "limit" => "integer (opsional)"
        ],
        "response_200" => [
            "status" => "success",
            "data" => "array of users"
        ]
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "GET",
        "autentikasi" => "Wajib",
        "description" => "Menampilkan data user berdasarkan ID",
        "param_body" => [
            "id" => "integer (path param)"
        ],
        "response_200" => [
            "status" => "success",
            "data" => "user data"
        ]
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "POST",
        "autentikasi" => "Wajib",
        "description" => "Tambah data user baru",
        "param_body" => [
            "name" => "string",
            "email" => "string",
            "password" => "string"
        ],
        "response_200" => [
            "status" => "success",
            "message" => "User berhasil ditambahkan"
        ]
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "PUT",
        "autentikasi" => "Wajib",
        "description" => "Edit data user berdasarkan ID",
        "param_body" => [
            "id" => "integer (path param)",
            "name" => "string",
            "email" => "string"
        ],
        "response_200" => [
            "status" => "success",
            "message" => "Data user berhasil diperbarui"
        ]
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "DELETE",
        "autentikasi" => "Wajib",
        "description" => "Hapus data user berdasarkan ID",
        "param_body" => [
            "id" => "integer (path param)"
        ],
        "response_200" => [
            "status" => "success",
            "message" => "Data user berhasil dihapus"
        ]
    ],
    [
        "endpoint" => "/api/v1/upload",
        "method" => "POST",
        "autentikasi" => "Wajib",
        "description" => "Upload file untuk user",
        "param_body" => [
            "file" => "file (multipart/form-data)"
        ],
        "response_200" => [
            "status" => "success",
            "message" => "File berhasil diupload"
        ]
    ]
];

header('Content-Type: application/json');
echo json_encode($api_contract, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
