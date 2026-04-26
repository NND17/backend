<?php
require_once "../config/db.php";
require_once "OtherFormService.php";

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT *
        FROM other_forms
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