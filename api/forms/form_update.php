<?php
require_once "../config/db.php";
require_once "FormService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$form_id = $data["form_id"] ?? null;
$student_id = $data["student_id"] ?? null;
$form_type = $data["form_type"] ?? "";
$status = $data["status"] ?? "";

if (!$form_id) {
    echo json_encode([
        "ok" => false,
        "message" => "form_id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        UPDATE forms
        SET
            student_id = :student_id,
            form_type = :form_type,
            status = :status
        WHERE form_id = :form_id
    ");

    $stmt->execute([
        "form_id" => $form_id,
        "student_id" => $student_id,
        "form_type" => $form_type,
        "status" => $status
    ]);

    echo json_encode([
        "ok" => true,
        "message" => "Form updated successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}