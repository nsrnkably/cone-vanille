<?php
class CustomerProfile extends CRUD
{
    protected $table = 'customer_profile';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'city_id', 'phone', 'address', 'birth_date', 'postal_code'];

    public static function create(int $userId): void
    {
        $stmt = self::db()->prepare('INSERT INTO customer_profile (user_id) VALUES (:user_id)');
        $stmt->execute(['user_id' => $userId]);
    }

    public static function findByUser(int $userId): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM customer_profile WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }
}