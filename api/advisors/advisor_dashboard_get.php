<?php
require_once "../config/db.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT 
            form_id,
            student_name,
            form_type,
            current_status,
            created_at
        FROM advisor_dashboard
        ORDER BY created_at DESC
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