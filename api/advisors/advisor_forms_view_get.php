<?php
require_once "../config/db.php";

header("Content-Type: application/json");

$advisor_id = $_GET["advisor_id"] ?? null;

try {
    $pdo = db();

    if ($advisor_id) {
        $stmt = $pdo->prepare("
            SELECT *
            FROM advisor_forms_view
            WHERE advisor_id = :advisor_id
            ORDER BY 1 ASC
        ");
        $stmt->execute([
            "advisor_id" => $advisor_id
        ]);
    } else {
        $stmt = $pdo->query("
            SELECT *
            FROM advisor_forms_view
            ORDER BY 1 ASC
        ");
    }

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