<?php
require_once "../config/db.php";
require_once "CreditOverloadService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data["student_id"] ?? null;
$requested_credits = $data["requested_credits"] ?? null;
$reason = $data["reason"] ?? "";
$status = $data["status"] ?? "Pending";

if (!$student_id || !$requested_credits || $reason === "") {
    echo json_encode([
        "ok" => false,
        "message" => "student_id, requested_credits, and reason are required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO credit_overload_requests (student_id, requested_credits, reason, status)
        VALUES (:student_id, :requested_credits, :reason, :status)
        RETURNING request_id
    ");

    $stmt->execute([
        "student_id" => $student_id,
        "requested_credits" => $requested_credits,
        "reason" => $reason,
        "status" => $status
    ]);

    $newRequest = $stmt->fetch();

    echo json_encode([
        "ok" => true,
        "message" => "Credit overload request added successfully",
        "request_id" => $newRequest["request_id"] ?? null
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}