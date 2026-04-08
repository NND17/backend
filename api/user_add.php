<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../../services/UserService.php';

$data = json_decode(file_get_contents("php://input"), true);

$full_name = trim($data["full_name"] ?? "");
$email = trim($data["email"] ?? "");
$password = trim($data["password"] ?? "");
$role = trim($data["role"] ?? "");

if ($full_name === "" || $email === "" || $password === "" || $role === "") {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

try {
    addUser([
        "full_name" => $full_name,
        "email" => $email,
        "password" => $password,
        "role" => $role
    ]);

    echo json_encode([
        "success" => true,
        "message" => "User added successfully"
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>