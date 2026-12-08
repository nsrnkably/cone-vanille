<?php

class Province extends CRUD
{
    protected $table = 'province';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'code'];

    /** Retourne toutes les provinces par ordre alphabétique. */
    public static function all(): array
    {
        $stmt = self::db()->prepare(
            'SELECT id, name FROM province ORDER BY name ASC'
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }
}