<?php
require_once "../config/db.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT *
        FROM study_plan_course
        ORDER BY 1 ASC
    ");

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