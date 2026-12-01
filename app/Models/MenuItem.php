<?php
namespace App\Models;
use PDO;
class MenuItem
{
    private PDO $db;
    public int $id = -1;
    public $restaurant_id; 
    public $name;       
    public $description;   
    public $price;      
    public $image_path;
    public $is_available;  
    public $created_at;  
    public $updated_at;
    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    public function getByRestaurant(int $restaurantId, int $ownerId): array
    {
        $sql = 'SELECT mi.*
                FROM menu_items mi
                JOIN restaurants r
                    ON mi.restaurant_id = r.id
                WHERE mi.restaurant_id = :restaurant_id
                  AND r.owner_id = :owner_id
                ORDER BY mi.created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'restaurant_id' => $restaurantId,
            'owner_id' => $ownerId
        ]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById(int $id, int $ownerId): array|false
    {
        $sql = 'SELECT mi.*
                FROM menu_items mi
                JOIN restaurants r
                    ON mi.restaurant_id = r.id
                WHERE mi.id = :id
                  AND r.owner_id = :owner_id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id,
            'owner_id' => $ownerId
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function create(int $restaurantId, int $ownerId, string $name, string $description, float $price, ?string $imagePath = null): bool {
        $sql = 'INSERT INTO menu_items (
                    restaurant_id,
                    name,
                    description,
                    price,
                    image_path
                )
                SELECT
                    r.id,
                    :name,
                    :description,
                    :price,
                    :image_path
                FROM restaurants r
                WHERE r.id = :restaurant_id
                AND r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'name' => trim($name),
            'description' => trim($description),
            'price' => $price,
            'image_path' => $imagePath,
            'restaurant_id' => $restaurantId,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }
    public function update(int $id, int $ownerId, string $name, string $description, float $price): bool {
        $sql = 'UPDATE menu_items mi
                SET name = :name,
                    description = :description,
                    price = :price,
                    updated_at = CURRENT_TIMESTAMP
                FROM restaurants r
                WHERE mi.restaurant_id = r.id
                AND mi.id = :id
                AND r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'name' => trim($name),
            'description' => trim($description),
            'price' => $price,
            'id' => $id,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }
    public function delete(int $id, int $ownerId): bool
    {
        $sql = 'DELETE FROM menu_items mi
                USING restaurants r
                WHERE mi.restaurant_id = r.id
                AND mi.id = :id
                AND r.owner_id = :owner_id';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id,
            'owner_id' => $ownerId
        ]);
        return $statement->rowCount() > 0;
    }
}