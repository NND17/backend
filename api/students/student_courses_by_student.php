<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$student_id = $_GET["student_id"] ?? null;

if (!$student_id) {
    echo json_encode([
        "ok" => false,
        "message" => "student_id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT *
        FROM student_courses
        WHERE student_id = :student_id
        ORDER BY 1 ASC
    ");

    $stmt->execute([
        "student_id" => $student_id
    ]);

    echo json_encode([
        "ok" => true,
        "data" => $stmt->fetchAll()
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}