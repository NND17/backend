<?php
class FormService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllForms() {
        $stmt = $this->pdo->query("SELECT * FROM forms ORDER BY form_id ASC");
        return $stmt->fetchAll();
    }

    public function addForm($student_id, $form_type, $status) {
        $stmt = $this->pdo->prepare("
            INSERT INTO forms (student_id, form_type, status)
            VALUES (:student_id, :form_type, :status)
            RETURNING form_id
        ");

        $stmt->execute([
            "student_id" => $student_id,
            "form_type" => $form_type,
            "status" => $status
        ]);

        return $stmt->fetch();
    }

    public function updateForm($form_id, $student_id, $form_type, $status) {
        $stmt = $this->pdo->prepare("
            UPDATE forms
            SET student_id=:student_id, form_type=:form_type, status=:status
            WHERE form_id=:form_id
        ");

        return $stmt->execute([
            "form_id" => $form_id,
            "student_id" => $student_id,
            "form_type" => $form_type,
            "status" => $status
        ]);
    }

    public function deleteForm($form_id) {
        $stmt = $this->pdo->prepare("
            DELETE FROM forms WHERE form_id = :form_id
        ");

        return $stmt->execute([
            "form_id" => $form_id
        ]);
    }
}