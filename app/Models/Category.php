<?php
class Category extends CRUD
{
    protected $table = 'category';
    protected $primaryKey = 'id';
    protected $fillable = ['name'];

    public static function all(): array
    {
        return self::db()->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
    }
}