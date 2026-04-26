<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$admin_id = $_GET["admin_id"] ?? null;

if (!$admin_id) {
    echo json_encode([
        "ok" => false,
        "message" => "admin_id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT *
        FROM admin
        WHERE admin_id = :admin_id
        LIMIT 1
    ");

    $stmt->execute([
        "admin_id" => $admin_id
    ]);

    $admin = $stmt->fetch();

    if ($admin) {
        echo json_encode([
            "ok" => true,
            "data" => $admin
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "message" => "Admin not found"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}