<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data["student_id"] ?? null;
$staff_id = $data["staff_id"] ?? null;
$appointment_date = $data["appointment_date"] ?? "";
$reason = $data["reason"] ?? "";
$status = $data["status"] ?? "Scheduled";

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO appointments (student_id, staff_id, appointment_date, reason, status)
        VALUES (:student_id, :staff_id, :appointment_date, :reason, :status)
        RETURNING appointment_id
    ");

    $stmt->execute([
        "student_id" => $student_id,
        "staff_id" => $staff_id,
        "appointment_date" => $appointment_date,
        "reason" => $reason,
        "status" => $status
    ]);

    $new = $stmt->fetch();

    echo json_encode([
        "ok" => true,
        "appointment_id" => $new["appointment_id"]
    ]);

} catch (Exception $e) {
    echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}