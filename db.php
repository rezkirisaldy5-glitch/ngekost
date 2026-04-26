<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// =============================================
// GANTI DATA INI SESUAI HOSTING ANDA
// =============================================
$host = "localhost";
$db_name = "kost_app";
$db_username = "USERNAME_DB_ANDA";  // Ganti dengan username database
$db_password = "PASSWORD_DB_ANDA";  // Ganti dengan password database
// =============================================

try {
    $conn = new PDO(
        "mysql:host=" . $host . ";dbname=" . $db_name . ";charset=utf8mb4",
        $db_username,
        $db_password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    echo json_encode([
        "status" => "error",
        "message" => "Koneksi database gagal: " . $exception->getMessage()
    ]);
    exit();
}
?>
