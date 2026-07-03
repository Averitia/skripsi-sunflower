<?php
$DB_HOST = 'localhost';
$DB_NAME = 'kasir_sunflower';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Koneksi Database Gagal</title>';
    echo '<style>body{font-family:Arial,sans-serif;background:#fff5f9;padding:40px;color:#111827}.box{max-width:760px;margin:auto;background:white;border:1px solid #f3d6e5;border-radius:20px;padding:24px;box-shadow:0 10px 25px rgba(17,24,39,.08)}code{background:#f9fafb;padding:2px 6px;border-radius:8px}</style>';
    echo '</head><body><div class="box"><h1>Koneksi database gagal</h1><p>Pastikan XAMPP MySQL menyala dan database <code>kasir_sunflower</code> sudah di-import.</p><p><strong>Pesan error:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p></div></body></html>';
    exit;
}
