<?php
class Shop extends Model
{
    /**
     * Recherche les crèmeries selon les filtres (nom, province, ville, tri).
     * Utilisée par l'accueil et par l'API /api/stores.
     */
    public static function search(array $filters = []): array
    {
        return [];
    }

    /** Retourne une crèmerie avec sa ville, sa province et ses images. */
    public static function find(int $id): ?array
    {
        return null;
    }

    /** Crée une crèmerie et retourne son id. */
    public static function create(array $data): int
    {
        return 0;
    }

    /** Modifie une crèmerie. */
    public static function update(int $id, array $data): void
    {
    }

    /** Supprime une crèmerie. */
    public static function delete(int $id): void
    {
    }

    /** Retourne les crèmeries d'un propriétaire. */
    public static function byOwner(int $ownerId): array
    {
        return [];
    }
}