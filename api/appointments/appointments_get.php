<?php
require_once "../config/db.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT *
        FROM appointments
        ORDER BY appointment_id ASC
    ");

    $rows = $stmt->fetchAll();

    echo json_encode([
        "ok" => true,
        "data" => $rows
    ]);

} catch (Exception $e) {
    echo json_encode(["ok" => false, "error" => $e->getMessage()]);
}