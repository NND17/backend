<?php
class GradeAppealService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM grade_appeals ORDER BY appeal_id ASC");
        return $stmt->fetchAll();
    }

    public function add($student_id, $course_id, $reason, $status) {
        $stmt = $this->pdo->prepare("
            INSERT INTO grade_appeals (student_id, course_id, reason, status)
            VALUES (:student_id, :course_id, :reason, :status)
            RETURNING appeal_id
        ");

        $stmt->execute([
            "student_id" => $student_id,
            "course_id" => $course_id,
            "reason" => $reason,
            "status" => $status
        ]);

        return $stmt->fetch();
    }
}