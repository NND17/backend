<?php
require_once "../../config/db.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    echo json_encode([
        "success" => true,
        "message" => "Database connected successfully"
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
}
?>