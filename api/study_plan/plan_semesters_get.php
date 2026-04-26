<?php
require_once "../config/db.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT *
        FROM plan_semesters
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