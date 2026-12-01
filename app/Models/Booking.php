<?php
namespace App\Models;
use PDO;
class Booking
{
    private PDO $db;
    public $id = -1;
    public $customer_id;
    public $restaurant_id;
    public $booking_time;
    public $party_size;
    public $note;
    public $booking_status;
    public $owner_note;
    public $created_at;
    public $updated_at;
    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    public function findById(int $id): array|false
    {
        $sql = 'SELECT * FROM bookings WHERE id = :id LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function findByCustomer(int $customer_id): array
    {
        $sql = 'SELECT b.*,
                    r.name AS restaurant_name,
                    r.address AS restaurant_address
                FROM bookings b
                JOIN restaurants r
                    ON b.restaurant_id = r.id
                WHERE b.customer_id = :customer_id
                ORDER BY b.booking_time DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'customer_id' => $customer_id
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getByRestaurant(int $restaurant_id): array
    {
        $sql = 'SELECT b.*,
                    u.full_name AS customer_name,
                    u.phone AS customer_phone,
                    u.email AS customer_email
                FROM bookings b
                JOIN users u
                    ON b.customer_id = u.id
                WHERE b.restaurant_id = :restaurant_id
                ORDER BY b.booking_time DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'restaurant_id' => $restaurant_id
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function countAllBooking(): int 
    {
        $sql = 'SELECT COUNT(*) FROM bookings';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        return (int) $statement->fetchColumn();
    }
    function bookingStatus(string $status): array
    {
        switch ($status) {
            case 'pending':
                return ['Chờ xác nhận', 'bg-warning text-dark'];
            case 'confirmed':
                return ['Đã xác nhận', 'bg-success'];
            case 'rejected':
                return ['Bị từ chối', 'bg-danger'];
            case 'cancelled':
                return ['Đã hủy', 'bg-secondary'];
            case 'completed':
                return ['Đã hoàn thành', 'bg-primary'];
            default:
                return ['Không xác định', 'bg-secondary'];
        }
    }
    public function getRecentBookings(int $limit = 5): array
    {
        $sql = 'SELECT
                    b.id,
                    u.full_name,
                    r.name AS restaurant_name,
                    b.booking_time,
                    b.party_size,
                    b.booking_status
                FROM bookings b
                JOIN users u
                    ON b.customer_id = u.id
                JOIN restaurants r
                    ON b.restaurant_id = r.id
                ORDER BY b.created_at DESC
                LIMIT :limit';
        $statement = $this->db->prepare($sql);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy các lượt đặt bàn gần đây thuộc những quán của một chủ quán.
     */
    public function getRecentBookingsByOwner(int $ownerId, int $limit = 5): array
    {
        $sql = 'SELECT
                    b.id,
                    u.full_name,
                    u.phone AS customer_phone,
                    r.name AS restaurant_name,
                    b.booking_time,
                    b.party_size,
                    b.booking_status,
                    b.note
                FROM bookings b
                JOIN restaurants r ON r.id = b.restaurant_id
                JOIN users u ON u.id = b.customer_id
                WHERE r.owner_id = :owner_id
                ORDER BY b.created_at DESC
                LIMIT :limit';
        $statement = $this->db->prepare($sql);
        $statement->bindValue('owner_id', $ownerId, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê tổng số lượt đặt bàn của các quán thuộc chủ quán.
     */
    public function countBookingsByOwner(int $ownerId): int
    {
        $sql = 'SELECT COUNT(*)
                FROM bookings b
                JOIN restaurants r ON r.id = b.restaurant_id
                WHERE r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute(['owner_id' => $ownerId]);
        return (int) $statement->fetchColumn();
    }

    public function countPendingBookingsByOwner(int $ownerId): int
    {
        $sql = "SELECT COUNT(*)
                FROM bookings b
                JOIN restaurants r ON r.id = b.restaurant_id
                WHERE r.owner_id = :owner_id
                  AND b.booking_status = 'pending'";
        $statement = $this->db->prepare($sql);
        $statement->execute(['owner_id' => $ownerId]);
        return (int) $statement->fetchColumn();
    }
    public function create (int $customer_id, int $restaurant_id, string $booking_time,
                            int $party_size, ?string $note): bool
    {
        $sql = 'INSERT INTO bookings (customer_id, restaurant_id, booking_time,
        party_size, note, booking_status) VALUES (:customer_id, :restaurant_id, :booking_time,
        :party_size, :note, :booking_status)';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'customer_id' => $customer_id,
            'restaurant_id' => $restaurant_id,
            'booking_time' => $booking_time,
            'party_size' => $party_size,
            'note' => $note,
            'booking_status' => 'pending'
        ]);
    }
    public function completeByOwner(int $booking_id, int $owner_id): bool
    {
        $sql = 'UPDATE bookings b 
                SET booking_status = :new_status,
                    updated_at = CURRENT_TIMESTAMP
                FROM restaurants r 
                WHERE b.restaurant_id = r.id
                        AND b.id = :booking_id
                        AND r.owner_id = :owner_id
                        AND b.booking_status = :current_status
                        AND b.booking_time <= CURRENT_TIMESTAMP';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'new_status' => 'completed',
            'booking_id' => $booking_id,
            'owner_id' => $owner_id,
            'current_status' => 'confirmed'
        ]);
        return $statement->rowCount() > 0;
    }
    public function getBookingsByOwner(int $ownerId): array
    {
        $sql = 'SELECT
                    b.*,
                    u.full_name AS customer_name,
                    u.phone AS customer_phone,
                    u.email AS customer_email,
                    r.name AS restaurant_name
                FROM bookings b
                JOIN restaurants r ON r.id = b.restaurant_id
                JOIN users u ON u.id = b.customer_id
                WHERE r.owner_id = :owner_id
                ORDER BY b.created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'owner_id' => $ownerId
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function updateStatusByOwner(int $booking_id, int $owner_id, string $newStatus) : bool
    {
        if (!in_array($newStatus, ['confirmed', 'rejected'], true)) {
            return false;
        }
        $sql = 'UPDATE bookings b
            SET booking_status = :new_status,
                updated_at = CURRENT_TIMESTAMP
            FROM restaurants r
            WHERE b.restaurant_id = r.id
                AND b.id = :booking_id
                AND r.owner_id = :owner_id
                AND b.booking_status = :current_status';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'new_status' => $newStatus,
            'booking_id' => $booking_id,
            'owner_id' => $owner_id,
            'current_status' => 'pending'
        ]);
        return $statement->rowCount() > 0;
    }
    public function requestCancelByCustomer(int $bookingId, int $customerId): bool {
        $marker = '[[CANCEL_REQUESTED]]';
        $sql = "UPDATE bookings
                SET booking_status = CASE
                    WHEN booking_status = 'pending' THEN 'cancelled'
                    ELSE 'confirmed'
                END,
                owner_note = CASE
                    WHEN booking_status = 'confirmed'
                    THEN CONCAT_WS(
                        E'\\n',
                        NULLIF(BTRIM(owner_note), ''),
                        CAST(:marker_add AS TEXT)
                    )
                    ELSE owner_note
                END,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
                    AND customer_id = :customer_id
                    AND booking_status IN ('pending', 'confirmed')
                    AND booking_time > CURRENT_TIMESTAMP
                    AND (
                        booking_status = 'pending'
                        OR POSITION(
                            CAST(:marker_check AS TEXT)
                            IN COALESCE(owner_note, '')
                        ) = 0
                    )";
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'marker_add' => $marker,
            'marker_check' => $marker,
            'id' => $bookingId,
            'customer_id' => $customerId
        ]);
        return $statement->rowCount() > 0;
    }
    public function approveCancelRequest(int $bookingId, int $ownerId): bool {
        $marker = '[[CANCEL_REQUESTED]]';
        $sql = "UPDATE bookings AS b
        SET
            booking_status = 'cancelled',
            owner_note = CONCAT_WS(
                E'\\n',
                NULLIF(BTRIM(REPLACE(COALESCE(b.owner_note, ''), :marker, '')), ''),
                '[[CANCEL_APPROVED]]'
            ),
            updated_at = CURRENT_TIMESTAMP
        FROM restaurants AS r
        WHERE b.id = :id
            AND r.id = b.restaurant_id
            AND r.owner_id = :owner_id
            AND b.booking_status = 'confirmed'
            AND POSITION(CAST(:marker_check AS TEXT) IN COALESCE(b.owner_note, '')) > 0";
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'marker' => $marker,
            'marker_check' => $marker,
            'id' => $bookingId,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }

    public function rejectCancelRequest(int $bookingId, int $ownerId): bool {
        $marker = '[[CANCEL_REQUESTED]]';
        $sql = "UPDATE bookings AS b
            SET owner_note = CONCAT_WS(
                    E'\\n',
                    NULLIF(
                        BTRIM(REPLACE(COALESCE(b.owner_note, ''), :marker, '')),
                        ''
                    ),
                    '[[CANCEL_REJECTED]]'
                ),
            updated_at = CURRENT_TIMESTAMP
        FROM restaurants AS r
        WHERE b.id = :id
            AND r.id = b.restaurant_id
            AND r.owner_id = :owner_id
            AND b.booking_status = 'confirmed'
            AND POSITION(
                CAST(:marker_check AS TEXT)
                IN COALESCE(b.owner_note, '')
            ) > 0  ";
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'marker' => $marker,
            'marker_check' => $marker,
            'id' => $bookingId,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }
}