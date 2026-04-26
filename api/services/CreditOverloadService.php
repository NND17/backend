<?php
class CreditOverloadService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT * FROM credit_overload_requests
            ORDER BY request_id ASC
        ");
        return $stmt->fetchAll();
    }

    public function add($student_id, $requested_credits, $reason, $status) {
        $stmt = $this->pdo->prepare("
            INSERT INTO credit_overload_requests
            (student_id, requested_credits, reason, status)
            VALUES (:student_id, :requested_credits, :reason, :status)
            RETURNING request_id
        ");

        $stmt->execute([
            "student_id" => $student_id,
            "requested_credits" => $requested_credits,
            "reason" => $reason,
            "status" => $status
        ]);

        return $stmt->fetch();
    }
}