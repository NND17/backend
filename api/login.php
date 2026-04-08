<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$password = trim($data["password"] ?? "");

if ($email === "" || $password === "") {
    echo json_encode([
        "ok" => false,
        "message" => "email and password are required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(["email" => $email]);

    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode([
            "ok" => false,
            "message" => "User not found"
        ]);
        exit;
    }

    if ($user["password"] !== $password) {
        echo json_encode([
            "ok" => false,
            "message" => "Wrong password"
        ]);
        exit;
    }

    echo json_encode([
        "ok" => true,
        "user" => [
            "user_id" => $user["user_id"],
            "full_name" => $user["full_name"],
            "email" => $user["email"],
            "role" => $user["role"]
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}