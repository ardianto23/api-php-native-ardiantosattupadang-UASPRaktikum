<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class UploadController extends BaseController
{
    private $uploadDir;

    public function __construct()
    {
        $this->uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    public function store()
    {
        // 🔹 Cek apakah file dikirim
        if (!isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
            return Response::jsonError(400, 'Tidak ada file yang diunggah. Pastikan key-nya adalah "file".', [
                'hint' => 'Gunakan form-data di Postman, key: file, type: File'
            ]);
        }

        $file = $_FILES['file'];

        // 🔹 Ekstensi yang diizinkan (hanya gambar)
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // 🔹 Tolak ekstensi berbahaya (php, html, exe, js, dll)
        $forbidden = ['php', 'html', 'htm', 'js', 'exe', 'sh', 'bat', 'cmd'];
        if (in_array($ext, $forbidden)) {
            return Response::jsonError(400, 'Ekstensi file tidak diizinkan demi keamanan.', [
                'forbidden_extensions' => $forbidden
            ]);
        }

        // 🔹 Validasi ekstensi gambar
        if (!in_array($ext, $allowedExtensions)) {
            return Response::jsonError(400, 'File tidak diizinkan. Hanya gambar yang diperbolehkan.', [
                'allowed_extensions' => $allowedExtensions
            ]);
        }

        // 🔹 Validasi ukuran maksimal 2MB
        if ($file['size'] > 2 * 1024 * 1024) {
            return Response::jsonError(400, 'Ukuran file terlalu besar (maksimal 2MB).');
        }

        // 🔹 Validasi error upload bawaan PHP
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return Response::jsonError(400, 'Terjadi kesalahan saat upload file.', [
                'php_error_code' => $file['error']
            ]);
        }

        // 🔹 Validasi MIME type (hanya image)
        $mime = mime_content_type($file['tmp_name']);
        if (strpos($mime, 'image/') !== 0) {
            return Response::jsonError(400, 'File bukan gambar valid (MIME type: ' . $mime . ')');
        }

        // 🔹 Hash nama file agar unik
        $hashedName = hash('sha256', time() . $file['name']) . '.' . $ext;
        $path = $this->uploadDir . $hashedName;

        // 🔹 Ukuran file dalam format mudah dibaca
        $readableSize = $this->formatFileSize($file['size']);

        // 🔹 Pindahkan file ke folder tujuan
        if (move_uploaded_file($file['tmp_name'], $path)) {
            // Tentukan base URL secara aman
            $scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
            $baseUrl = $scheme . '://' . $host;

            $relativePath = '/uploads/' . $hashedName;
            $fullSrc = $baseUrl . $relativePath;

            return Response::json([
                'message' => 'File berhasil diunggah.',
                'original_name' => $file['name'],
                'hashed_name' => $hashedName,
                'size_bytes' => $file['size'],
                'size_readable' => $readableSize,
                'type' => $mime,
                'path' => $relativePath,
                'src' => $fullSrc,
                'source' => ltrim($relativePath, '/')
            ]);
        }

        // 🔹 Jika gagal
        return Response::jsonError(500, 'Gagal memindahkan file ke direktori upload.');
    }

    // 🔹 Fungsi bantu: konversi ukuran file
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return $bytes . ' byte';
        } else {
            return '0 bytes';
        }
    }

    public function index()
    {
        return Response::json([
            'message' => 'Endpoint upload siap digunakan.'
        ]);
    }
}
