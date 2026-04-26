<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$id = $_GET["id"] ?? $_GET["student_id"] ?? null;

if (!$id) {
    echo json_encode([
        "ok" => false,
        "message" => "id is required"
    ]);
    exit;
}

try {
    $pdo = db();

    $stmt = $pdo->prepare("
        SELECT *
        FROM students
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        "id" => $id
    ]);

    $student = $stmt->fetch();

    if ($student) {
        echo json_encode([
            "ok" => true,
            "data" => $student
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "message" => "Student not found"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}