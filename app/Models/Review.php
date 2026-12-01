<?php
namespace App\Models;
use PDO;
class Review {
    private PDO $db;
    public $id = -1;
    public $customer_id;
    public $restaurant_id;
    public $booking_id;
    public $rating;
    public $comment;
    public $proof_image;
    public $review_status;
    public $moderation_note;
    public $created_at;
    public $updated_at;
    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    public function create(
        int $customer_id,
        int $restaurant_id,
        ?int $booking_id,
        int $rating,
        string $comment,
        ?string $proof_image = null
    ): bool {
        if ($rating < 1 || $rating > 5) 
            return false;
        $sql = 'INSERT INTO reviews (
                customer_id,
                restaurant_id,
                booking_id,
                rating,
                comment,
                proof_image
            )
            VALUES (
                :customer_id,
                :restaurant_id,
                :booking_id,
                :rating,
                :comment,
                :proof_image
            )';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'customer_id' => $customer_id,
            'restaurant_id' => $restaurant_id,
            'booking_id' => $booking_id,
            'rating' => $rating,
            'comment' => trim($comment),
            'proof_image' => $proof_image
        ]);
    }
    public function findById(int $id): array|false
    {
        $sql = 'SELECT *
                FROM reviews
                WHERE id = :id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function findByCustomer(int $customer_id): array
    {
        $sql = 'SELECT rv.*,
                    r.name AS restaurant_name,
                    r.address AS restaurant_address
                FROM reviews rv
                JOIN restaurants r
                    ON rv.restaurant_id = r.id
                WHERE rv.customer_id = :customer_id
                ORDER BY rv.created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'customer_id' => $customer_id
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getByRestaurant(int $restaurant_id): array
    {
        $sql = 'SELECT rv.*,
                    u.full_name
                FROM reviews rv
                JOIN users u
                    ON rv.customer_id = u.id
                WHERE rv.restaurant_id = :restaurant_id
                AND rv.review_status = :status
                ORDER BY rv.created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'restaurant_id' => $restaurant_id,
            'status' => 'visible'
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function countAllReview(): int
    {
        $sql = 'SELECT COUNT(*) FROM reviews';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        return (int) $statement->fetchColumn();
    }
    function reviewStatus(string $status): array
    {
        switch ($status) {
            case 'visible':
                return ['Công khai', 'bg-success'];
            case 'pending':
                return ['Chờ duyệt', 'bg-warning text-dark'];
            case 'hidden':
                return ['Đang ẩn', 'bg-secondary'];
            case 'removed':
                return ['Đã gỡ', 'bg-danger'];
            default:
                return ['Không xác định', 'bg-secondary'];
        }
    }
    
    public function getRecentReviews(int $limit = 5): array
    {
        $sql = 'SELECT
                    rv.id,
                    u.full_name,
                    r.name AS restaurant_name,
                    rv.rating,
                    rv.comment,
                    rv.review_status,
                    rv.created_at
                FROM reviews rv
                JOIN users u
                    ON rv.customer_id = u.id
                JOIN restaurants r
                    ON rv.restaurant_id = r.id
                ORDER BY rv.created_at DESC
                LIMIT :limit';
        $statement = $this->db->prepare($sql);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Đếm đánh giá thuộc các quán của chủ quán.
     */
    public function countReviewsByOwner(int $ownerId): int
    {
        $sql = 'SELECT COUNT(*)
                FROM reviews rv
                JOIN restaurants r ON r.id = rv.restaurant_id
                WHERE r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute(['owner_id' => $ownerId]);
        return (int) $statement->fetchColumn();
    }

    /**
     * Điểm trung bình của các đánh giá đang công khai thuộc chủ quán.
     */
    public function getAverageRatingByOwner(int $ownerId): float
    {
        $sql = "SELECT COALESCE(AVG(rv.rating), 0)
                FROM reviews rv
                JOIN restaurants r ON r.id = rv.restaurant_id
                WHERE r.owner_id = :owner_id
                  AND rv.review_status = 'visible'";
        $statement = $this->db->prepare($sql);
        $statement->execute(['owner_id' => $ownerId]);
        return (float) $statement->fetchColumn();
    }


    /**
     * Tìm đánh giá của một khách hàng tại một địa điểm.
     */
    public function findByCustomerAndRestaurant(int $customerId, int $restaurantId): array|false
    {
        $sql = 'SELECT *
                FROM reviews
                WHERE customer_id = :customer_id
                  AND restaurant_id = :restaurant_id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'customer_id' => $customerId,
            'restaurant_id' => $restaurantId
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Chỉ lấy đánh giá thuộc đúng khách hàng đang đăng nhập (chống IDOR).
     */
    public function findOwnedById(int $reviewId, int $customerId): array|false
    {
        $sql = 'SELECT rv.*, r.name AS restaurant_name
                FROM reviews rv
                INNER JOIN restaurants r ON r.id = rv.restaurant_id
                WHERE rv.id = :review_id
                  AND rv.customer_id = :customer_id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'review_id' => $reviewId,
            'customer_id' => $customerId
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật nội dung đánh giá của chính khách hàng đó.
     */
    public function updateOwned(
        int $reviewId,
        int $customerId,
        int $rating,
        string $comment
    ): bool {
        if ($rating < 1 || $rating > 5) {
            return false;
        }

        $sql = 'UPDATE reviews
                SET rating = :rating,
                    comment = :comment,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :review_id
                  AND customer_id = :customer_id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'rating' => $rating,
            'comment' => trim($comment),
            'review_id' => $reviewId,
            'customer_id' => $customerId
        ]);
        return $statement->rowCount() > 0;
    }
}