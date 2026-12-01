<?php
namespace App\Models;
use PDO;
class Report {
    private PDO $db;
    public int $id = -1;
    public $reporter_id;
    public $review_id;
    public $restaurant_id;
    public $reason;
    public $description;
    public $report_status;
    public $created_at;
    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    function requireAdmin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login', true, 303);
            exit;
        }
        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập trang này.');
        }
    }
    public function create(int $reporter_id, ?int $review_id, ?int $restaurant_id, string $reason, ?string $description): bool
    {
        if (
            ($review_id === null && $restaurant_id === null) ||
            ($review_id !== null && $restaurant_id !== null)
        ) {
            return false;
        }
        if ($review_id !== null) {
            $check = $this->db->prepare(
                'SELECT 1 FROM reviews WHERE id = :id'
            );
            $check->execute(['id' => $review_id]);

            if (!$check->fetchColumn()) {
                return false;
            }
        }
        if ($restaurant_id !== null) {
            $check = $this->db->prepare(
                'SELECT 1 FROM restaurants WHERE id = :id'
            );
            $check->execute(['id' => $restaurant_id]);

            if (!$check->fetchColumn()) {
                return false;
            }
        }
        $sql = 'INSERT INTO reports(reporter_id, review_id, restaurant_id, reason, description)
                VALUES (:reporter_id, :review_id, :restaurant_id, :reason, :description)';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'reporter_id' => $reporter_id,
            'review_id' => $review_id,
            'restaurant_id' => $restaurant_id,
            'reason' => trim($reason),
            'description' => $description !== null ? trim($description) : null
        ]);
    }
    public function getAllReport(): array
    {
        $this->requireAdmin();
        $sql = 'SELECT
                    rp.*,
                    u.full_name AS reporter_name, rv.comment AS review_comment, rv.rating AS review_rating,
                    COALESCE(r_review.name, r_target.name) AS restaurant_name,
                    CASE
                        WHEN rp.review_id IS NOT NULL
                        THEN \'review\'
                        ELSE \'restaurant\'
                    END AS target_type
                FROM reports rp
                JOIN users u ON rp.reporter_id = u.id
                LEFT JOIN reviews rv ON rp.review_id = rv.id
                LEFT JOIN restaurants r_review ON rv.restaurant_id = r_review.id
                LEFT JOIN restaurants r_target ON rp.restaurant_id = r_target.id
                ORDER BY rp.created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById(int $id): array|false
    {
        $this->requireAdmin();
        $sql = 'SELECT
                    rp.*,
                    u.full_name AS reporter_name,
                    u.email AS reporter_email,
                    rv.comment AS review_comment,
                    rv.rating AS review_rating,
                    rv.customer_id AS review_customer_id,
                    COALESCE(r_review.name, r_target.name) AS restaurant_name,
                    CASE
                        WHEN rp.review_id IS NOT NULL
                        THEN \'review\'
                        ELSE \'restaurant\'
                    END AS target_type
                FROM reports rp
                JOIN users u ON rp.reporter_id = u.id
                LEFT JOIN reviews rv ON rp.review_id = rv.id
                LEFT JOIN restaurants r_review ON rv.restaurant_id = r_review.id
                LEFT JOIN restaurants r_target ON rp.restaurant_id = r_target.id
                WHERE rp.id = :id LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function approve(int $id): bool
    {
        try {
            $this->db->beginTransaction();
            $sql = 'SELECT *
                    FROM reports
                    WHERE id = :id
                    FOR UPDATE';
            $statement = $this->db->prepare($sql);
            $statement->execute([
                'id' => $id
            ]);
            $report = $statement->fetch(PDO::FETCH_ASSOC);
            if (
                !$report ||
                $report['report_status'] !== 'pending'
            ) {
                $this->db->rollBack();
                return false;
            }
            if ($report['review_id'] !== null) {
                $sql = 'UPDATE reviews
                        SET review_status = :status,
                            updated_at = CURRENT_TIMESTAMP
                        WHERE id = :id';
                $statement = $this->db->prepare($sql);
                $statement->execute([
                    'status' => 'hidden',
                    'id' => $report['review_id']
                ]);
                if ($statement->rowCount() === 0) {
                    throw new \RuntimeException(
                        'Không thể cập nhật đánh giá.'
                    );
                }
            }
            $sql = 'UPDATE reports
                    SET report_status = :status
                    WHERE id = :id';
            $statement = $this->db->prepare($sql);
            $statement->execute([
                'status' => 'approved',
                'id' => $id
            ]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
    public function reject(int $id): bool
    {
        $sql = 'UPDATE reports
                SET report_status = :status
                WHERE id = :id
                AND report_status = :current_status';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'status' => 'rejected',
            'id' => $id,
            'current_status' => 'pending'
        ]);
        return $statement->rowCount() > 0;
    }
}