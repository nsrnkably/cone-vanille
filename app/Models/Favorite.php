<?php

class Favorite extends CRUD
{
    // La clé primaire est composée (user_id, shop_id) : les méthodes génériques de CRUD (selectId, update, delete) ne sont donc pas utilisées ici.
    protected $table = 'favorite';
    protected $fillable = ['user_id', 'shop_id'];

    /** Ajoute une crèmerie aux favoris (sans erreur si elle y est déjà). */
    public static function add(int $userId, int $shopId): void
    {
        $stmt = self::db()->prepare(
            'INSERT IGNORE INTO favorite (user_id, shop_id) VALUES (:user_id, :shop_id)'
        );
        $stmt->execute(['user_id' => $userId, 'shop_id' => $shopId]);
    }

    /** Retire une crèmerie des favoris. */
    public static function remove(int $userId, int $shopId): void
    {
        $stmt = self::db()->prepare(
            'DELETE FROM favorite WHERE user_id = :user_id AND shop_id = :shop_id'
        );
        $stmt->execute(['user_id' => $userId, 'shop_id' => $shopId]);
    }

    /** Retourne les id des crèmeries favorites d'un client. */
    public static function shopIdsForUser(int $userId): array
    {
        $stmt = self::db()->prepare('SELECT shop_id FROM favorite WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);

        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /** La crèmerie est-elle dans les favoris de ce client ? */
    public static function exists(int $userId, int $shopId): bool
    {
        $stmt = self::db()->prepare(
            'SELECT 1 FROM favorite WHERE user_id = :user_id AND shop_id = :shop_id'
        );
        $stmt->execute(['user_id' => $userId, 'shop_id' => $shopId]);

        return (bool) $stmt->fetchColumn();
    }
}