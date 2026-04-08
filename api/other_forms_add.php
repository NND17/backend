<?php
require_once "../config/db.php";
require_once "OtherFormService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$student_id = $data["student_id"] ?? null;
$title = $data["title"] ?? "";
$description = $data["description"] ?? "";
$status = $data["status"] ?? "Pending";

if (!$student_id || $title === "") {
    echo json_encode([
        "ok" => false,
        "message" => "student_id and title are required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO other_forms (student_id, title, description, status)
        VALUES (:student_id, :title, :description, :status)
        RETURNING other_form_id
    ");

    $stmt->execute([
        "student_id" => $student_id,
        "title" => $title,
        "description" => $description,
        "status" => $status
    ]);

    $newOtherForm = $stmt->fetch();

    echo json_encode([
        "ok" => true,
        "message" => "Other form added successfully",
        "other_form_id" => $newOtherForm["other_form_id"] ?? null
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}