<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$advisor_id = $_GET["advisor_id"] ?? null;

if (!$advisor_id) {
    echo json_encode([
        "ok" => false,
        "message" => "advisor_id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT *
        FROM advisor
        WHERE advisor_id = :advisor_id
        LIMIT 1
    ");

    $stmt->execute([
        "advisor_id" => $advisor_id
    ]);

    $advisor = $stmt->fetch();

    if ($advisor) {
        echo json_encode([
            "ok" => true,
            "data" => $advisor
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "message" => "Advisor not found"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}