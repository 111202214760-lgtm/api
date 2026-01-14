<?php
header("Content-Type: application/json");

if (!isset($_POST['email']) || !isset($_POST['password'])) {
    echo json_encode([
        "status" => false,
        "message" => "Request tidak valid"
    ]);
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

if ($email === "rafi@gmail.com" && $password === "123") {
    echo json_encode([
        "status" => true,
        "message" => "Login berhasil",
        "data" => [
            "id_user" => 1,
            "nama" => "Rafi",
            "email" => $email,
            "role" => "user"
        ]
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Email atau password salah"
    ]);
}
