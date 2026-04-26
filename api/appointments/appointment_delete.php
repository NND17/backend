<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$appointment_id = $data["appointment_id"] ?? null;

if (!$appointment_id) {
    echo json_encode(["ok" => false, "message" => "appointment_id is required"]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        DELETE FROM appointments
        WHERE appointment_id = :appointment_id
    ");

    $stmt->execute([
        "appointment_id" => $appointment_id
    ]);

    echo json_encode([
        "ok" => true,
        "message" => "Deleted successfully"
    ]);

} catch (Exception $e) {
    echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}