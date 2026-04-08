<?php
require_once "../config/db.php";
require_once "FormService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$form_id = $data["form_id"] ?? null;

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
        DELETE FROM forms
        WHERE form_id = :form_id
    ");

    $stmt->execute([
        "form_id" => $form_id
    ]);

    echo json_encode([
        "ok" => true,
        "message" => "Form deleted successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}