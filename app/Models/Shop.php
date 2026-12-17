<?php
class Shop extends CRUD
{
    protected $table = 'shop';
    protected $primaryKey = 'id';
    protected $fillable = ['owner_id', 'city_id', 'name', 'description', 'address', 'postal_code', 'latitude', 'longitude'];

    /**
     * Recherche les crèmeries selon les filtres (nom, province, ville, tri).
     * Utilisée par l'accueil et par l'API /api/stores.
     */
    public static function search(array $filters = []): array
    {
        $params = [];
        $sort = $filters['sort'] ?? 'name';
        $distanceSql = '';

        // Calcule la distance pour le tri par proximité.
        if ($sort === 'proximity') {
            if (isset($filters['latitude'], $filters['longitude'])) {
                $distanceSql = ",
                    CASE
                        WHEN s.latitude BETWEEN -90 AND 90
                            AND s.longitude BETWEEN -180 AND 180
                        THEN ST_Distance_Sphere(
                            POINT(
                                CASE WHEN s.longitude = -180 THEN 180 ELSE s.longitude END,
                                s.latitude
                            ),
                            POINT(:longitude, :latitude)
                        ) / 1000
                        ELSE NULL
                    END AS distance_km";

                $params['latitude'] = $filters['latitude'];
                $params['longitude'] = $filters['longitude'] == -180
                    ? 180 : $filters['longitude'];
            } else {
                $sort = 'name';
            }
        }

        $sql = "SELECT s.id, s.name, s.description, s.address, s.postal_code, s.created_at,
                    c.name AS city, p.name AS province,
                    (SELECT si.image_url FROM shop_image si
                        WHERE si.shop_id = s.id ORDER BY si.position LIMIT 1) AS image_url,
                    (SELECT ROUND(AVG(r.rating), 1) FROM review r
                        WHERE r.shop_id = s.id) AS average_rating,
                    (SELECT GROUP_CONCAT(cat.name ORDER BY cat.name SEPARATOR ', ')
                        FROM shop_has_category shc
                        JOIN category cat ON cat.id = shc.category_id
                        WHERE shc.shop_id = s.id) AS categories
                    $distanceSql
                FROM shop s
                JOIN city c     ON c.id = s.city_id
                JOIN province p ON p.id = c.province_id
                WHERE 1 = 1";

        // Filtre les crèmeries selon leur propriétaire.
        if (isset($filters['owner_id'])) {
            $sql .= " AND s.owner_id = :owner_id";
            $params['owner_id'] = $filters['owner_id'];
        }

        // Filtre les crèmeries favorites d'un client (page Mes favoris).
        if (isset($filters['favorite_user_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM favorite f
                                WHERE f.shop_id = s.id AND f.user_id = :favorite_user_id)";
            $params['favorite_user_id'] = $filters['favorite_user_id'];
        }

        if (!empty($filters['q'])) {
            $sql .= " AND s.name LIKE :q";
            $params['q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['province_id'])) {
            $sql .= " AND c.province_id = :province_id";
            $params['province_id'] = $filters['province_id'];
        }

        if (!empty($filters['city_id'])) {
            $sql .= " AND s.city_id = :city_id";
            $params['city_id'] = $filters['city_id'];
        }

        if (!empty($filters['categories'])) {
            // Un paramètre par catégorie cochée : :cat0, :cat1, ...
            $placeholders = [];

            foreach (array_values($filters['categories']) as $i => $categoryId) {
                $placeholders[] = ":cat$i";
                $params["cat$i"] = $categoryId;
            }

            $sql .= " AND EXISTS (SELECT 1 FROM shop_has_category shc
                                WHERE shc.shop_id = s.id
                                AND shc.category_id IN (" . implode(', ', $placeholders) . "))";
        }

        // Tri : seulement des valeurs prévues, jamais du texte reçu tel quel.
        $orders = [
            'name'      => 's.name ASC',
            'rating'    => 'average_rating IS NULL, average_rating DESC, s.name ASC',
            'newest'    => 's.created_at DESC',
            'proximity' => 'distance_km IS NULL, distance_km ASC, s.name ASC, s.id ASC',
        ];

        $sql .= ' ORDER BY ' . ($orders[$sort] ?? $orders['name']);

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /** Retourne une crèmerie avec sa ville, sa province, ses images, ses catégories et sa note moyenne. */
    public static function find(int $id): ?array
    {
        $sql = "SELECT s.*, c.name AS city, p.name AS province,
                    c.province_id AS province_id,
                    (SELECT ROUND(AVG(r.rating), 1)
                        FROM review r
                        WHERE r.shop_id = s.id) AS average_rating
                FROM shop s
                JOIN city c ON c.id = s.city_id
                JOIN province p ON p.id = c.province_id
                WHERE s.id = :id";

        $stmt = self::db()->prepare($sql);
        $stmt->execute(['id' => $id]);

        $shop = $stmt->fetch();

        if (!$shop) {
            return null;
        }

        // Récupère les catégories associées à la crèmerie.
        $sql = "SELECT cat.id, cat.name
                FROM category cat
                JOIN shop_has_category shc ON shc.category_id = cat.id
                WHERE shc.shop_id = :id
                ORDER BY cat.name";

        $stmt = self::db()->prepare($sql);
        $stmt->execute(['id' => $id]);

        $shop['categories'] = $stmt->fetchAll();

        // Récupère les images de la crèmerie dans l'ordre de leur position.
        $sql = "SELECT id, image_url, position
                FROM shop_image
                WHERE shop_id = :id
                ORDER BY position";

        $stmt = self::db()->prepare($sql);
        $stmt->execute(['id' => $id]);

        $shop['images'] = $stmt->fetchAll();

        return $shop;
    }

    /** Crée une crèmerie et retourne son id. */
    public static function create(array $data): int
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            $shop = new Shop();

            $shopId = $shop->insert([
                'owner_id'    => $data['owner_id'],
                'city_id'     => $data['city_id'],
                'name'        => $data['name'],
                'description' => $data['description'],
                'address'     => $data['address'],
                'postal_code' => $data['postal_code'],
                'latitude'    => $data['latitude'] ?? null,
                'longitude'   => $data['longitude'] ?? null,
            ]);

            if ($shopId === false) {
                throw new RuntimeException(
                    'Impossible de créer la crèmerie.'
                );
            }

            self::saveCategories($db, $shopId, $data);

            // Enregistre les images de la crèmerie.
            ShopImage::replaceForShop($shopId, $data['images']);

            $db->commit();

            return $shopId;

        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** Modifie une crèmerie. */
    public static function updateShop(int $id, array $data): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            $shop = new Shop();

            $fields = [
                'city_id'     => $data['city_id'],
                'name'        => $data['name'],
                'description' => $data['description'],
                'address'     => $data['address'],
                'postal_code' => $data['postal_code'],
            ];

            // Actualise les coordonnées uniquement si elles ont été recalculées.
            if (array_key_exists('latitude', $data)
                && array_key_exists('longitude', $data)) {
                $fields['latitude'] = $data['latitude'];
                $fields['longitude'] = $data['longitude'];
            }

            $updated = $shop->update($fields, $id);

            if (!$updated) {
                throw new RuntimeException(
                    'Impossible de modifier la crèmerie.'
                );
            }

            // Supprime les anciennes associations aux catégories.
            $stmt = $db->prepare(
                'DELETE FROM shop_has_category WHERE shop_id = :id'
            );
            $stmt->execute(['id' => $id]);

            // Enregistre les nouvelles catégories.
            self::saveCategories($db, $id, $data);

            // Remplace les images de la crèmerie.
            ShopImage::replaceForShop($id, $data['images']);

            $db->commit();

        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /** Supprime une crèmerie. */
    public static function deleteShop(int $id): void
    {
        $shop = new Shop();

        try {
            $deleted = $shop->delete($id);
        } catch (PDOException $e) {
            if ((int) $e->errorInfo[1] === 1451) {
                throw new RuntimeException(
                    'Impossible de supprimer une crèmerie dont des produits ont déjà été commandés.'
                );
            }

            throw $e;
        }

        if (!$deleted) {
            throw new RuntimeException(
                'Impossible de supprimer la crèmerie.'
            );
        }
    }

    /** Retourne les crèmeries d'un propriétaire. */
    public static function byOwner(int $ownerId): array
    {
        return self::search(['owner_id' => $ownerId]);
    }

    /** Enregistre les catégories d'une crèmerie. */
    private static function saveCategories(PDO $db, int $shopId, array $data): void
    {
        $stmt = $db->prepare(
            'INSERT INTO shop_has_category (shop_id, category_id)
            VALUES (:shop_id, :category_id)'
        );

        foreach ($data['category_ids'] ?? [] as $categoryId) {
            $stmt->execute([
                'shop_id'     => $shopId,
                'category_id' => $categoryId,
            ]);
        }
    }
}