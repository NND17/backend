<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$user_id = $_GET["user_id"] ?? null;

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
        SELECT user_id, full_name, email, role
        FROM users
        WHERE user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute([
        "user_id" => $user_id
    ]);

    $user = $stmt->fetch();

    if ($user) {
        echo json_encode([
            "ok" => true,
            "data" => $user
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "message" => "User not found"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}