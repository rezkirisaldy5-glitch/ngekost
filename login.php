<?php
include_once 'db.php';

$data = json_decode(file_get_contents("php://input"));

if (empty($data->email) || empty($data->password)) {
    echo json_encode(["status" => "error", "message" => "Email dan password wajib diisi."]);
    exit();
}

$query = "SELECT id_user, nama_lengkap, email, no_hp, password, role, foto_profil FROM users WHERE email = :email LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bindParam(":email", $data->email);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    echo json_encode(["status" => "error", "message" => "Email tidak terdaftar."]);
    exit();
}

$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!password_verify($data->password, $row['password'])) {
    echo json_encode(["status" => "error", "message" => "Password salah."]);
    exit();
}

echo json_encode([
    "status" => "success",
    "message" => "Login berhasil.",
    "data" => [
        "id_user" => $row['id_user'],
        "nama_lengkap" => $row['nama_lengkap'],
        "email" => $row['email'],
        "no_hp" => $row['no_hp'],
        "role" => $row['role'],
        "foto_profil" => $row['foto_profil']
    ]
]);
?>
