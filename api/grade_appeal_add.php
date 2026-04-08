<?php
require_once "../config/db.php";
require_once "FormService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data["student_id"] ?? null;
$course_id = $data["course_id"] ?? null;
$reason = $data["reason"] ?? "";
$status = $data["status"] ?? "Pending";

if (!$student_id || !$course_id || $reason === "") {
    echo json_encode([
        "ok" => false,
        "message" => "student_id, course_id, and reason are required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO grade_appeals (student_id, course_id, reason, status)
        VALUES (:student_id, :course_id, :reason, :status)
        RETURNING appeal_id
    ");

    $stmt->execute([
        "student_id" => $student_id,
        "course_id" => $course_id,
        "reason" => $reason,
        "status" => $status
    ]);

    $newAppeal = $stmt->fetch();

    echo json_encode([
        "ok" => true,
        "message" => "Grade appeal added successfully",
        "appeal_id" => $newAppeal["appeal_id"] ?? null
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}