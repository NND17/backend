<?php
require_once "../config/db.php";
require_once "AdviseeService.php";

header("Content-Type: application/json");

$staff_id = $_GET["staff_id"] ?? null;

if (!$staff_id) {
    echo json_encode([
        "ok" => false,
        "message" => "staff_id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT s.*
        FROM students s
        WHERE s.advisor_id = :staff_id
    ");

    $stmt->execute([
        "staff_id" => $staff_id
    ]);

    echo json_encode([
        "ok" => true,
        "data" => $stmt->fetchAll()
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}