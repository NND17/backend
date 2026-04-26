<?php
require_once "../config/db.php";
require_once "FormService.php";

header("Content-Type: application/json");

try {
    $pdo = db();
    $service = new FormService($pdo);

    $forms = $service->getAllForms();

    echo json_encode([
        "ok" => true,
        "data" => $forms
    ]);

} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}

header("Content-Type: application/json");

try {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT *
        FROM forms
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