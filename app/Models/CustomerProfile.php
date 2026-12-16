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

        /** Profil d'un utilisateur avec le nom de sa ville et de sa province (null s'il n'a pas de profil). */
    public static function details(int $userId): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT cp.*, c.name AS city, c.province_id, p.name AS province
             FROM customer_profile cp
             LEFT JOIN city c ON c.id = cp.city_id
             LEFT JOIN province p ON p.id = c.province_id
             WHERE cp.user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch() ?: null;
    }

    /** Met à jour le profil d'un utilisateur. Les champs vides sont enregistrés à NULL. */
    public static function updateForUser(int $userId, array $data): void
    {
        $stmt = self::db()->prepare(
            'UPDATE customer_profile
             SET phone = :phone, address = :address, birth_date = :birth_date,
                 city_id = :city_id, postal_code = :postal_code
             WHERE user_id = :user_id'
        );
        $stmt->execute([
            'phone'       => $data['phone'] ?: null,
            'address'     => $data['address'] ?: null,
            'birth_date'  => $data['birth_date'] ?: null,
            'city_id'     => $data['city_id'] ?: null,
            'postal_code' => $data['postal_code'] ?: null,
            'user_id'     => $userId,
        ]);
    }

    public static function findByUser(int $userId): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM customer_profile WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }
}