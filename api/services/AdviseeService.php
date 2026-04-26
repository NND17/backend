<?php
class AdviseeService {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAdviseesByStaffId(int $staff_id): array {
        $stmt = $this->pdo->prepare("
            SELECT s.*
            FROM students s
            WHERE s.advisor_id = :staff_id
            ORDER BY s.student_id ASC
        ");

        $stmt->execute([
            "staff_id" => $staff_id
        ]);

        return $stmt->fetchAll();
    }
}