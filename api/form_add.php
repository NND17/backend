<?php
require_once "../config/db.php";
require_once "FormService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data["student_id"] ?? null;
$form_type = $data["form_type"] ?? "";
$status = $data["status"] ?? "Pending";

if (!$student_id || $form_type === "") {
    echo json_encode([
        "ok" => false,
        "message" => "student_id and form_type are required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO forms (student_id, form_type, status)
        VALUES (:student_id, :form_type, :status)
        RETURNING form_id
    ");

    $stmt->execute([
        "student_id" => $student_id,
        "form_type" => $form_type,
        "status" => $status
    ]);

    $newForm = $stmt->fetch();

    echo json_encode([
        "ok" => true,
        "message" => "Form added successfully",
        "form_id" => $newForm["form_id"] ?? null
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}