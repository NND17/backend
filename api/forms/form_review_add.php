<?php
require_once "../config/db.php";
require_once "FormService.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$form_id = $data["form_id"] ?? null;
$reviewer_id = $data["reviewer_id"] ?? null;
$review_status = $data["review_status"] ?? "";
$comments = $data["comments"] ?? "";

if (!$form_id || !$reviewer_id || $review_status === "") {
    echo json_encode([
        "ok" => false,
        "message" => "form_id, reviewer_id, and review_status are required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        INSERT INTO form_reviews (form_id, reviewer_id, review_status, comments)
        VALUES (:form_id, :reviewer_id, :review_status, :comments)
        RETURNING review_id
    ");

    $stmt->execute([
        "form_id" => $form_id,
        "reviewer_id" => $reviewer_id,
        "review_status" => $review_status,
        "comments" => $comments
    ]);

    $newReview = $stmt->fetch();

    echo json_encode([
        "ok" => true,
        "message" => "Form review added successfully",
        "review_id" => $newReview["review_id"] ?? null
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}