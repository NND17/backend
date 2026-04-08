<?php
class OtherFormService {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAllOtherForms(): array {
        $stmt = $this->pdo->query("
            SELECT *
            FROM other_forms
            ORDER BY other_form_id ASC
        ");
        return $stmt->fetchAll();
    }

    public function addOtherForm(
        int $student_id,
        string $title,
        string $description = "",
        string $status = "Pending"
    ): array|false {
        $stmt = $this->pdo->prepare("
            INSERT INTO other_forms (student_id, title, description, status)
            VALUES (:student_id, :title, :description, :status)
            RETURNING other_form_id
        ");

        $stmt->execute([
            "student_id" => $student_id,
            "title" => $title,
            "description" => $description,
            "status" => $status
        ]);

        return $stmt->fetch();
    }
}