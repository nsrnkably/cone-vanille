<?php

class ShopImage extends CRUD
{
    protected $table = 'shop_image';
    protected $primaryKey = 'id';
    protected $fillable = ['shop_id', 'image_url', 'position'];

    public const MAX_IMAGES = 3;

    // Taille maximale d'un fichier image : 2 Mo.
    public const MAX_FILE_SIZE = 2 * 1024 * 1024;

    // Dossier public où les images téléversées sont enregistrées.
    public const UPLOAD_DIR = '/uploads/shops/';

    // Formats acceptés et extension utilisée pour chacun.
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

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
            // Image téléversée sur notre site : déjà vérifiée.
            if (self::isUploadedPath($url)) {
                continue;
            }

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
     * Combine les URL et les fichiers reçus, case par case.
     * Dans une case, un fichier choisi remplace l'URL.
     * Renvoie ['images' => liste des images, 'error' => message ou null].
     */
    public static function fromRequest(mixed $urls, mixed $files): array
    {
        $urls = is_array($urls) ? $urls : [];
        $fileErrors = is_array($files['error'] ?? null) ? $files['error'] : [];
        $count = max(count($urls), count($fileErrors));
        $images = [];

        for ($i = 0; $i < $count; $i++) {
            $fileError = $fileErrors[$i] ?? UPLOAD_ERR_NO_FILE;

            // Aucun fichier dans cette case : on garde l'URL.
            if ($fileError === UPLOAD_ERR_NO_FILE) {
                $images[] = $urls[$i] ?? '';
                continue;
            }

            $upload = self::saveUpload(
                $files['tmp_name'][$i] ?? '',
                $fileError,
                (int) ($files['size'][$i] ?? 0)
            );

            if ($upload['error'] !== null) {
                return ['images' => self::cleanUrls($urls), 'error' => $upload['error']];
            }

            $images[] = $upload['path'];
        }

        $images = self::cleanUrls($images);

        return ['images' => $images, 'error' => self::validateUrls($images)];
    }

    /**
     * Vérifie un fichier téléversé et l'enregistre dans public/uploads/shops.
     * Renvoie ['path' => chemin public, 'error' => message ou null].
     */
    private static function saveUpload(string $tmpName, int $error, int $size): array
    {
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE || $size > self::MAX_FILE_SIZE) {
            return ['path' => null, 'error' => 'Une des images dépasse 2 Mo.'];
        }

        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($tmpName)) {
            return ['path' => null, 'error' => 'Le téléversement d\'une image a échoué.'];
        }

        // Vérifie le vrai type du fichier (pas seulement son nom).
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($tmpName);

        if (!isset(self::ALLOWED_TYPES[$type])) {
            return ['path' => null, 'error' => 'Formats acceptés : JPG, PNG ou WebP.'];
        }

        // Nom unique et aléatoire pour éviter d'écraser un autre fichier.
        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$type];
        $folder = dirname(__DIR__, 2) . '/public' . self::UPLOAD_DIR;

        if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
            return ['path' => null, 'error' => 'Le téléversement d\'une image a échoué.'];
        }

        if (!move_uploaded_file($tmpName, $folder . $name)) {
            return ['path' => null, 'error' => 'Le téléversement d\'une image a échoué.'];
        }

        return ['path' => self::UPLOAD_DIR . $name, 'error' => null];
    }

    /**
     * Indique si le chemin correspond à une image téléversée sur notre site.
     */
    private static function isUploadedPath(string $url): bool
    {
        return preg_match('#^/uploads/shops/[a-f0-9]{32}\.(jpg|png|webp)$#', $url) === 1;
    }

    /**
     * Supprime du dossier uploads les fichiers qui ne sont plus utilisés.
     * Les URL externes (http, https) sont ignorées.
     */
    public static function deleteUnusedFiles(array $oldImages, array $newImages): void
    {
        $folder = dirname(__DIR__, 2) . '/public';

        foreach (array_diff($oldImages, $newImages) as $url) {
            if (self::isUploadedPath($url) && is_file($folder . $url)) {
                unlink($folder . $url);
            }
        }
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