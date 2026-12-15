<?php

class Review extends CRUD
{
    protected $table = 'review';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'shop_id', 'rating', 'comment'];

    /** Retourne les avis d'une crèmerie avec le nom de leurs auteurs. */
    public static function byShop(int $shopId): array
    {
        $sql = "SELECT r.id, r.user_id, r.rating, r.comment, r.created_at,
                       u.first_name, u.last_name
                FROM review r
                JOIN user u ON u.id = r.user_id
                WHERE r.shop_id = :shop_id
                ORDER BY r.created_at DESC, r.id DESC";

        $stmt = self::db()->prepare($sql);
        $stmt->execute(['shop_id' => $shopId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Vérifie si un utilisateur a déjà publié un avis pour cette crèmerie. */
    public static function existsForUser(int $shopId, int $userId): bool
    {
        $sql = "SELECT 1
                FROM review
                WHERE shop_id = :shop_id
                AND user_id = :user_id";

        $stmt = self::db()->prepare($sql);
        $stmt->execute([
            'shop_id' => $shopId,
            'user_id' => $userId,
        ]);

        return $stmt->fetchColumn() !== false;
    }
}