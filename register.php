<?php
include_once 'db.php';

$data = json_decode(file_get_contents("php://input"));

if (
    empty($data->nama_lengkap) ||
    empty($data->email) ||
    empty($data->no_hp) ||
    empty($data->password) ||
    empty($data->role)
) {
    echo json_encode(["status" => "error", "message" => "Semua field wajib diisi."]);
    exit();
}

// Cek apakah email sudah terdaftar
$query = "SELECT id_user FROM users WHERE email = :email";
$stmt = $conn->prepare($query);
$stmt->bindParam(":email", $data->email);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    echo json_encode(["status" => "error", "message" => "Email sudah terdaftar. Silakan gunakan email lain."]);
    exit();
}

// Validasi role
$role = in_array($data->role, ['seeker', 'owner']) ? $data->role : 'seeker';

// Hash password
$password_hash = password_hash($data->password, PASSWORD_BCRYPT);

// Insert user baru
$query = "INSERT INTO users (nama_lengkap, email, no_hp, password, role) VALUES (:nama_lengkap, :email, :no_hp, :password, :role)";
$stmt = $conn->prepare($query);
$stmt->bindParam(":nama_lengkap", $data->nama_lengkap);
$stmt->bindParam(":email", $data->email);
$stmt->bindParam(":no_hp", $data->no_hp);
$stmt->bindParam(":password", $password_hash);
$stmt->bindParam(":role", $role);

if ($stmt->execute()) {
    $user_id = $conn->lastInsertId();
    echo json_encode([
        "status" => "success",
        "message" => "Registrasi berhasil.",
        "data" => [
            "id_user" => $user_id,
            "nama_lengkap" => $data->nama_lengkap,
            "email" => $data->email,
            "no_hp" => $data->no_hp,
            "role" => $role,
            "foto_profil" => null
        ]
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Registrasi gagal. Coba lagi."]);
}
?>
