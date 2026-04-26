<?php
require_once "../../config/db.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT user_id, full_name, email, role
        FROM users
        ORDER BY user_id ASC
    ");

    $users = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "data" => $users
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Internal server error"
    ]);
}
?>