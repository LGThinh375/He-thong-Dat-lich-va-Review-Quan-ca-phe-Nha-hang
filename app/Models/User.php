<?php
namespace App\Models;
use PDO;
class User
{
    private PDO $db;
    public int $id = -1;
    public $full_name;
    public $email;
    public $password_hash;
    public $phone;
    public $role;
    public $account_status;
    public $created_at;
    public $updated_at;
    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    public function findByEmail(string $email): array|false
    {
        $sql = 'SELECT id, full_name, email, password_hash, 
                role, account_status
                FROM users
                WHERE LOWER(email)  = LOWER(:email) LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute(['email' => trim($email)]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function findById(int $id): array|false
    {
        $sql = 'SELECT id, full_name, email, phone,
                       role, account_status, created_at,
                       updated_at
                FROM users
                WHERE id = :id
                LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id' => $id
        ]);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
    public function emailExists(string $email, int $excludeId): bool
    {
        $sql = 'SELECT COUNT(*)
                FROM users
                WHERE LOWER(email) = LOWER(:email)
                AND id <> :id';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            'email' => trim($email),
            'id' => $excludeId
        ]);
        return (int) $statement->fetchColumn() > 0;
    }
    public function create(
        string $full_name, 
        string $email, string $phone, string $password_hash
    ) : bool {
        $sql = 'INSERT INTO users (full_name, email, phone, password_hash, role)
                VALUES (:full_name, :email, :phone, :password_hash, :role)';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'full_name' => $full_name,
            'email' => trim($email),
            'phone' => $phone,
            'password_hash' => $password_hash,
            'role' => 'customer'
        ]);
    }
    public function createOwner(
        string $full_name,
        string $email,
        string $phone,
        string $password_hash
    ): bool {
        $sql = 'INSERT INTO users (full_name, email, phone, password_hash, role)
                VALUES (:full_name, :email, :phone, :password_hash, :role)';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'full_name' => trim($full_name),
            'email' => trim($email),
            'phone' => $phone,
            'password_hash' => $password_hash,
            'role' => 'owner'
        ]);
    }

    public function getAllUser(): array
    {
        $sql = 'SELECT id, full_name, email, phone,
                       role, account_status, created_at
                FROM users
                ORDER BY created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function countAllActiveUser(): int
    {
        $sql = 'SELECT COUNT(*) FROM users';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        return (int) $statement->fetchColumn();
    } 
    public function updateUserStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['active', 'suspended'], true)) {
            return false;
        }
        $sql = 'UPDATE users
                SET account_status = :status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'status' => $status,
            'id' => $id
        ]);
    }
    public function updateUser(int $id, string $full_name, string $phone, string $email): bool
    {
        $sql = 'UPDATE users
            SET full_name = :full_name,
                email = :email,
                phone = :phone,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id';
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'full_name' => trim($full_name),
            'email' => trim ($email),
            'phone' => $phone,
            'id' => $id
        ]);
    }
}