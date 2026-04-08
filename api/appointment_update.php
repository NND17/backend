<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$appointment_id = $data["appointment_id"] ?? null;
$student_id = $data["student_id"] ?? null;
$staff_id = $data["staff_id"] ?? null;
$appointment_date = $data["appointment_date"] ?? "";
$reason = $data["reason"] ?? "";
$status = $data["status"] ?? "";

if (!$appointment_id) {
    echo json_encode(["ok" => false, "message" => "appointment_id is required"]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        UPDATE appointments
        SET
            student_id = :student_id,
            staff_id = :staff_id,
            appointment_date = :appointment_date,
            reason = :reason,
            status = :status
        WHERE appointment_id = :appointment_id
    ");

    $stmt->execute([
        "appointment_id" => $appointment_id,
        "student_id" => $student_id,
        "staff_id" => $staff_id,
        "appointment_date" => $appointment_date,
        "reason" => $reason,
        "status" => $status
    ]);

    echo json_encode([
        "ok" => true,
        "message" => "Updated successfully"
    ]);

} catch (Exception $e) {
    echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}