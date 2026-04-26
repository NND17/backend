<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../services/UserService.php';
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON",
        "raw" => $raw
    ]);
    exit;
}
if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON"
    ]);
    exit;
}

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

$allowedRoles = ["Student", "Advisor", "Admin"];
if (!in_array($role, $allowedRoles)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid role"
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email format"
    ]);
    exit;
}

try {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    addUser([
        "full_name" => $full_name,
        "email" => $email,
        "password" => $hashedPassword,
        "role" => $role
    ]);

    echo json_encode([
        "success" => true,
        "message" => "User added successfully"
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "message" => "Internal server error"
    ]);
}
?>