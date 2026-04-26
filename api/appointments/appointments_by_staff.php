<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$staff_id = $_GET["staff_id"] ?? null;

if (!$staff_id) {
    echo json_encode(["ok" => false, "message" => "staff_id required"]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT *
        FROM appointments
        WHERE staff_id = :staff_id
        ORDER BY appointment_date ASC
    ");

    $stmt->execute(["staff_id" => $staff_id]);

    echo json_encode([
        "ok" => true,
        "data" => $stmt->fetchAll()
    ]);

} catch (Exception $e) {
    echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}
