<?php

class City extends CRUD
{
    protected $table = 'city';
    protected $primaryKey = 'id';
    protected $fillable = ['province_id', 'name'];
    
    /** Retourne les villes d'une province. */
    public static function byProvince(int $provinceId): array
    {
        $stmt = self::db()->prepare(
            'SELECT id, name FROM city
             WHERE province_id = :province_id
             ORDER BY name ASC'
        );

        $stmt->execute(['province_id' => $provinceId]);

        return $stmt->fetchAll();
    }

    /** Retourne toutes les villes par ordre alphabétique. */
    public static function all(): array
    {
        $stmt = self::db()->prepare(
            'SELECT id, name FROM city ORDER BY name ASC'
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }
}