<?php
require_once __DIR__ . '/../config/db.php';

function getAllUsers(): array {
    $pdo = db();
    $stmt = $pdo->query("
        SELECT user_id, full_name, email, password, role
        FROM users
        ORDER BY user_id ASC
    ");
    return $stmt->fetchAll();
}

function addUser(array $data): bool {
    $pdo = db();

    $sql = "INSERT INTO users (full_name, email, password, role)
            VALUES (:full_name, :email, :password, :role)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ":full_name" => $data["full_name"],
        ":email" => $data["email"],
        ":password" => $data["password"],
        ":role" => $data["role"]
    ]);
}

function getAdvisees(): array {
    $pdo = db();

    $stmt = $pdo->query("
        SELECT user_id, full_name, email, role
        FROM users
        WHERE role = 'Student'
        ORDER BY user_id ASC
    ");

    return $stmt->fetchAll();
}
?>