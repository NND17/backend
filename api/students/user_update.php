<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data["user_id"] ?? null;
$full_name = $data["full_name"] ?? "";
$email = $data["email"] ?? "";
$role = $data["role"] ?? "";

if (!$user_id) {
    echo json_encode([
        "ok" => false,
        "message" => "user_id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        UPDATE users
        SET
            full_name = :full_name,
            email = :email,
            role = :role
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        "user_id" => $user_id,
        "full_name" => $full_name,
        "email" => $email,
        "role" => $role
    ]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            "ok" => true,
            "message" => "User updated successfully"
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "message" => "User not found or no changes made"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}