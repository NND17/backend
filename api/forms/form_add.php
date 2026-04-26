<?php
require_once "../config/db.php";
require_once "FormService.php";
require_once "../utils/validator.php";

header("Content-Type: application/json");

// 1. قراءة البيانات
$data = json_decode(file_get_contents("php://input"), true);

// 2. Validation JSON
$error = validateJson($data);
if ($error) {
    echo json_encode(["ok" => false, "message" => $error]);
    exit;
}

// 3. استخراج البيانات
$student_id = $data["student_id"] ?? null;
$form_type = $data["form_type"] ?? "";
$status = $data["status"] ?? "Pending";

// 4. Validation Required
$error = validateRequired([
    "student_id" => $student_id,
    "form_type" => $form_type
]);

if ($error) {
    echo json_encode(["ok" => false, "message" => $error]);
    exit;
}

// 5. Validation Enum
$allowedTypes = ["CreditOverload", "prerequisiteWaiver", "Grade_Appeal", "Other"];
$error = validateEnum($form_type, $allowedTypes, "form_type");
if ($error) {
    echo json_encode(["ok" => false, "message" => $error]);
    exit;
}

$allowedStatus = ["Submitted", "Advisor_Approved", "Admin_Approved", "Advisor_Rejected", "Admin_Rejected", "Pending"];
$error = validateEnum($status, $allowedStatus, "status");
if ($error) {
    echo json_encode(["ok" => false, "message" => $error]);
    exit;
}

// 6. تنفيذ العملية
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
        "message" => "Internal server error"
    ]);
}