<?php
namespace App\Models;
use PDO;
class Restaurant
{
    private PDO $db;
    public int $id = -1;
    public $owner_id;
    public $name;
    public $restaurant_type;
    public $description;
    public $address;
    public $area;
    public $phone;
    public $opening_time;
    public $closing_time;
    public $cover_image;
    public $restaurant_status;
    public $created_at;
    public $updated_at;
    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    public function getAllRestaurant(): array
    {
        $sql = 'SELECT id, owner_id, name, restaurant_type,
                   description, address, area, phone,
                   opening_time, closing_time, cover_image,
                   restaurant_status, created_at
            FROM restaurants
            WHERE restaurant_status = :status
            ORDER BY created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'status' => 'active'
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById(int $id): array|false
    {
        $sql = 'SELECT id, owner_id, name, restaurant_type,
                    description, address, area, phone,
                    opening_time, closing_time, cover_image,
                    restaurant_status, created_at, updated_at
                FROM restaurants
                WHERE id = :id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function countAllRestaurant(): int
    {
        $sql = 'SELECT COUNT(*)
                FROM restaurants';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        return (int) $statement->fetchColumn();
    }
    function restaurantTypeLabel(string $type): string
    {
        return match ($type) {
            'cafe' => 'Quán cà phê',
            'restaurant' => 'Nhà hàng',
            default => 'Địa điểm ăn uống',
        };
    }
    public function getFeaturedRestaurants(
        string $q = '',
        string $type = '',
        string $area = ''
    ): array {
        $sql = "SELECT r.id, r.name, r.restaurant_type,
                        r.description, r.address, r.area,
                        r.opening_time, r.closing_time,
                        r.cover_image,
                        COALESCE(AVG(rv.rating), 0) AS average_rating,
                        COUNT(rv.id) AS review_count
                FROM restaurants r
                LEFT JOIN reviews rv
                    ON rv.restaurant_id = r.id
                    AND rv.review_status = 'visible'
                WHERE r.restaurant_status = 'active'";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (
                r.name ILIKE :q
                OR r.description ILIKE :q
                OR r.address ILIKE :q
                OR r.area ILIKE :q
            )";
            $params['q'] = '%' . $q . '%';
        }
        if (in_array($type, ['cafe', 'restaurant', 'other'], true)) {
            $sql .= " AND r.restaurant_type = :type";
            $params['type'] = $type;
        }
        if ($area !== '') {
            $sql .= " AND r.area ILIKE :area";
            $params['area'] = '%' . $area . '%';
        }
        $sql .= " GROUP BY r.id
                ORDER BY average_rating DESC,
                        review_count DESC,
                        r.created_at DESC
                LIMIT 8";
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Danh sách quán thuộc chủ tài khoản đang đăng nhập.
     * Các số liệu con được truy vấn riêng để tránh nhân bản bản ghi khi JOIN.
     */
    public function getByOwner(int $ownerId): array
    {
        $sql = "SELECT
                    r.id,
                    r.name,
                    r.restaurant_type,
                    r.address,
                    r.area,
                    r.phone,
                    r.opening_time,
                    r.closing_time,
                    r.restaurant_status,
                    (SELECT COUNT(*)
                     FROM bookings b
                     WHERE b.restaurant_id = r.id) AS booking_count,
                    (SELECT COUNT(*)
                     FROM reviews rv
                     WHERE rv.restaurant_id = r.id) AS review_count
                FROM restaurants r
                WHERE r.owner_id = :owner_id
                ORDER BY r.created_at DESC";
        $statement = $this->db->prepare($sql);
        $statement->execute(['owner_id' => $ownerId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByOwner(int $ownerId): int
    {
        $sql = 'SELECT COUNT(*) FROM restaurants WHERE owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute(['owner_id' => $ownerId]);
        return (int) $statement->fetchColumn();
    }

    /** Lấy một quán nếu quán đó thuộc đúng chủ tài khoản. */
    public function findOwnedById(int $restaurantId, int $ownerId): array|false
    {
        $sql = 'SELECT id, owner_id, name, restaurant_type, description,
                       address, area, phone, opening_time, closing_time,
                       cover_image, restaurant_status, created_at, updated_at
                FROM restaurants
                WHERE id = :id AND owner_id = :owner_id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $restaurantId,
            'owner_id' => $ownerId
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function createForOwner(int $ownerId, array $data): int
    {
        $sql = 'INSERT INTO restaurants
                    (owner_id, name, restaurant_type, description, address,
                     area, phone, opening_time, closing_time, cover_image,
                     restaurant_status)
                VALUES
                    (:owner_id, :name, :restaurant_type, :description, :address,
                     :area, :phone, :opening_time, :closing_time, :cover_image,
                     :restaurant_status)
                RETURNING id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'owner_id' => $ownerId,
            'name' => $data['name'],
            'restaurant_type' => $data['restaurant_type'],
            'description' => $data['description'],
            'address' => $data['address'],
            'area' => $data['area'],
            'phone' => $data['phone'],
            'opening_time' => $data['opening_time'],
            'closing_time' => $data['closing_time'],
            'cover_image' => $data['cover_image'],
            'restaurant_status' => $data['restaurant_status']
        ]);
        return (int) $statement->fetchColumn();
    }

    public function updateOwned(int $restaurantId, int $ownerId, array $data): bool
    {
        $sql = 'UPDATE restaurants
                SET name = :name,
                    restaurant_type = :restaurant_type,
                    description = :description,
                    address = :address,
                    area = :area,
                    phone = :phone,
                    opening_time = :opening_time,
                    closing_time = :closing_time,
                    cover_image = :cover_image,
                    restaurant_status = :restaurant_status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id AND owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'name' => $data['name'],
            'restaurant_type' => $data['restaurant_type'],
            'description' => $data['description'],
            'address' => $data['address'],
            'area' => $data['area'],
            'phone' => $data['phone'],
            'opening_time' => $data['opening_time'],
            'closing_time' => $data['closing_time'],
            'cover_image' => $data['cover_image'],
            'restaurant_status' => $data['restaurant_status'],
            'id' => $restaurantId,
            'owner_id' => $ownerId
        ]);
    }

    public function getImagesByOwner(int $restaurantId, int $ownerId): array
    {
        $sql = 'SELECT ri.id, ri.restaurant_id, ri.image_path, ri.alt_text,
                       ri.is_primary, ri.display_order, ri.created_at
                FROM restaurant_images ri
                INNER JOIN restaurants r ON r.id = ri.restaurant_id
                WHERE ri.restaurant_id = :restaurant_id
                  AND r.owner_id = :owner_id
                ORDER BY ri.display_order ASC, ri.id ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'restaurant_id' => $restaurantId,
            'owner_id' => $ownerId
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addImageForOwner(
        int $restaurantId,
        int $ownerId,
        string $imagePath,
        string $altText = ''
    ): bool {
        $sql = 'INSERT INTO restaurant_images
                    (restaurant_id, image_path, alt_text, display_order)
                SELECT r.id, :image_path, :alt_text,
                       COALESCE((SELECT MAX(display_order) + 1
                                 FROM restaurant_images
                                 WHERE restaurant_id = r.id), 0)
                FROM restaurants r
                WHERE r.id = :restaurant_id AND r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'image_path' => $imagePath,
            'alt_text' => $altText,
            'restaurant_id' => $restaurantId,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }

    public function findImageOwnedById(int $imageId, int $ownerId): array|false
    {
        $sql = 'SELECT ri.id, ri.image_path, ri.restaurant_id
                FROM restaurant_images ri
                INNER JOIN restaurants r ON r.id = ri.restaurant_id
                WHERE ri.id = :image_id AND r.owner_id = :owner_id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'image_id' => $imageId,
            'owner_id' => $ownerId
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteImageOwned(int $imageId, int $ownerId): bool
    {
        $sql = 'DELETE FROM restaurant_images ri
                USING restaurants r
                WHERE ri.restaurant_id = r.id
                  AND ri.id = :image_id
                  AND r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'image_id' => $imageId,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }

    public function searchRestaurants(
        string $q = '',
        string $type = '',
        string $area = '',
        string $muc = ''
    ): array {
        $boLocMuc = [
            'relax' => 'Không gian được thiết kế mở',
            'food'  => 'Mô hình kết hợp quán cà phê và nhà hàng/quán ăn',
            'date'  => 'Mang phong cách ấm cúng, riêng tư với ánh sáng dịu nhẹ và giai điệu Acoustic',
            'work'  => 'Không gian yên tĩnh, tối ưu hóa cho sự tập trung và sáng tạo'
        ];
        $sql = "
            SELECT
                r.id,
                r.name,
                r.restaurant_type,
                r.description,
                r.address,
                r.area,
                r.opening_time,
                r.closing_time,
                r.cover_image,
                COALESCE(AVG(rv.rating), 0) AS average_rating,
                COUNT(rv.id) AS review_count
            FROM restaurants r
            LEFT JOIN reviews rv
                ON rv.restaurant_id = r.id
                AND rv.review_status = 'visible'
            WHERE r.restaurant_status = 'active'
        ";
        $params = [];
        if (isset($boLocMuc[$muc])) {
            if ($muc === 'relax') {
                $sql .= "
                    AND (
                        r.description ILIKE :muc
                        OR r.name ILIKE '%Trốn%'
                    )
                ";
                $params['muc'] = '%' . $boLocMuc[$muc] . '%';
            } elseif ($muc === 'date') {
                $sql .= "
                    AND (
                        r.description ILIKE :muc
                        OR r.name ILIKE '%Tần Số%'
                    )
                ";
                $params['muc'] = '%' . $boLocMuc[$muc] . '%';
            } else {
                $sql .= " AND r.description ILIKE :muc";
                $params['muc'] = '%' . $boLocMuc[$muc] . '%';
            }
        }
        if ($q !== '') {
            $sql .= "
                AND (
                    r.name ILIKE :q1
                    OR r.description ILIKE :q2
                    OR r.address ILIKE :q3
                    OR r.area ILIKE :q4
                )
            ";
            $keyword = '%' . $q . '%';
            $params['q1'] = $keyword;
            $params['q2'] = $keyword;
            $params['q3'] = $keyword;
            $params['q4'] = $keyword;
        }
        // Lọc loại địa điểm
        if (in_array($type, ['cafe', 'restaurant', 'other'], true)) {
            $sql .= " AND r.restaurant_type = :type";
            $params['type'] = $type;
        }
        // Lọc tỉnh/thành
        if ($area !== '') {
            $sql .= " AND r.area ILIKE :area";
            $params['area'] = '%' . $area . '%';
        }
        $sql .= "
            GROUP BY r.id
            ORDER BY
                average_rating DESC,
                review_count DESC,
                r.created_at DESC,
                r.id ASC
        ";
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getImagesByRestaurant(int $restaurantId): array
    {
        $sql = 'SELECT id, image_path, alt_text, is_primary
                FROM restaurant_images
                WHERE restaurant_id = :restaurant_id
                ORDER BY is_primary DESC, display_order ASC, id ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute(['restaurant_id' => $restaurantId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getMenuByRestaurant(int $restaurantId): array
    {
        $sql = 'SELECT id, name, description, price, image_path
                FROM menu_items
                WHERE restaurant_id = :restaurant_id
                  AND is_available = TRUE
                ORDER BY name ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute(['restaurant_id' => $restaurantId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}