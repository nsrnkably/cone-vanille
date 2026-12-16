<?php

class CustomerOrder extends CRUD
{
    protected $table = 'customer_order';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'created_at'
    ];

    /**
     * Retourne les commandes d'un client avec leur montant total.
     */
    public static function byUser(int $userId): array
    {
        $sql = "SELECT o.id,
                       o.order_number,
                       o.status,
                       o.created_at,
                       (SELECT SUM(oi.subtotal)
                        FROM order_item oi
                        WHERE oi.order_id = o.id) AS total_amount
                FROM customer_order o
                WHERE o.user_id = :user_id
                ORDER BY o.created_at DESC, o.id DESC";

        $stmt = self::db()->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    /**
     * Retourne une commande appartenant au client connecté.
     */
    public static function findByUser(int $id, int $userId): ?array
    {
        $sql = "SELECT o.id,
                    o.order_number,
                    o.status,
                    o.created_at,
                    (SELECT SUM(oi.subtotal)
                        FROM order_item oi
                        WHERE oi.order_id = o.id) AS total_amount
                FROM customer_order o
                WHERE o.id = :id
                AND o.user_id = :user_id";

        $stmt = self::db()->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Retourne les articles d'une commande.
     */
    public static function itemsByOrder(int $orderId): array
    {
        $sql = "SELECT p.name AS product_name,
                    oi.quantity,
                    oi.unit_price,
                    oi.subtotal
                FROM order_item oi
                INNER JOIN product p ON p.id = oi.product_id
                WHERE oi.order_id = :order_id
                ORDER BY oi.id";

        $stmt = self::db()->prepare($sql);
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }
}
