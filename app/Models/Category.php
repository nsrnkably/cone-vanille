<?php
class Category extends Model
{
    public static function all(): array
    {
        return self::db()->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
    }
}