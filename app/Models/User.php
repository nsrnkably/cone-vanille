<?php
class User extends CRUD
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $fillable = ['first_name', 'last_name', 'email', 'password_hash', 'role'];

    public static function findByEmail(string $email): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM `user` WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $stmt = self::db()->prepare('SELECT 1 FROM `user` WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT id, first_name, last_name, email, role, created_at FROM `user` WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Crée le compte et son profil client en une seule transaction :
     * soit les deux sont enregistrés, soit aucun.
     */
    public static function createWithProfile(array $data): int
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'INSERT INTO `user` (first_name, last_name, email, password_hash, role)
                 VALUES (:first_name, :last_name, :email, :password_hash, :role)'
            );
            $stmt->execute([
                'first_name'    => $data['first_name'],
                'last_name'     => $data['last_name'],
                'email'         => $data['email'],
                'password_hash' => $data['password_hash'],
                'role'          => 'client',
            ]);
            $userId = (int) $db->lastInsertId();

            CustomerProfile::create($userId);

            $db->commit();
            return $userId;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

        /**
     * Met à jour le prénom et le nom, puis le profil client s'il y en a un.
     * Les deux tables sont modifiées dans une seule transaction, comme à l'inscription.
     */
    public static function updateWithProfile(int $userId, array $data, bool $hasProfile): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            (new User)->update([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
            ], $userId);

            if ($hasProfile) {
                CustomerProfile::updateForUser($userId, $data);
            }

            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }
}