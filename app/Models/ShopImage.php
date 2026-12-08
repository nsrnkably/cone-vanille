<?php

class ShopImage extends CRUD
{
    protected $table = 'shop_image';
    protected $primaryKey = 'id';
    protected $fillable = ['shop_id', 'image_url', 'position'];

    public const MAX_IMAGES = 3;

    /**
     * Images d'une crèmerie, dans l'ordre d'affichage.
     */
    public static function forShop(int $shopId): array
    {
        $stmt = self::db()->prepare(
            'SELECT id, image_url, position FROM shop_image WHERE shop_id = :shop_id ORDER BY position'
        );
        $stmt->execute(['shop_id' => $shopId]);

        return $stmt->fetchAll();
    }

    /**
     * Nettoie les URL reçues du formulaire : enlève les espaces, les champs vides et les doublons.
     */
    public static function cleanUrls(mixed $input): array
    {
        if (!is_array($input)) {
            return [];
        }

        $urls = array_map(fn($url) => is_string($url) ? trim($url) : '', $input);

        return array_values(array_unique(array_filter($urls, fn($url) => $url !== '')));
    }

    /**
     * Valide les URL déjà nettoyées. Renvoie un message d'erreur, ou null si tout est correct.
     */
    public static function validateUrls(array $urls): ?string
    {
        if (count($urls) === 0) {
            return 'Au moins une image est obligatoire.';
        }

        if (count($urls) > self::MAX_IMAGES) {
            return 'Maximum ' . self::MAX_IMAGES . ' images.';
        }

        foreach ($urls as $url) {
            $scheme = parse_url($url, PHP_URL_SCHEME);

            if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                return 'Une des adresses d\'image n\'est pas valide.';
            }

            if (mb_strlen($url) > 2048) {
                return 'Une des adresses d\'image est trop longue.';
            }
        }

        return null;
    }

    /**
     * Remplace toutes les images d'une crèmerie par la nouvelle liste.
     * L'ordre de la liste devient l'ordre d'affichage (position 1, 2, 3…).
     */
    public static function replaceForShop(int $shopId, array $urls): void
    {
        $db = self::db();
        $ownTransaction = !$db->inTransaction();

        if ($ownTransaction) {
            $db->beginTransaction();
        }

        try {
            $delete = $db->prepare('DELETE FROM shop_image WHERE shop_id = :shop_id');
            $delete->execute(['shop_id' => $shopId]);

            $insert = $db->prepare(
                'INSERT INTO shop_image (shop_id, image_url, position) VALUES (:shop_id, :image_url, :position)'
            );

            foreach (array_values($urls) as $index => $url) {
                $insert->execute([
                    'shop_id'   => $shopId,
                    'image_url' => $url,
                    'position'  => $index + 1,
                ]);
            }

            if ($ownTransaction) {
                $db->commit();
            }
        } catch (Throwable $e) {
            if ($ownTransaction) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}