<?php

/**
 * Classe CRUD (abstraite)
 * Classe parente de tous les modèles (même principe que dans le cours).
 * Elle donne accès à la connexion et contient les méthodes communes.
 * Chaque modèle enfant définit $table, $primaryKey et $fillable.
 *
 * Différence avec la version du cours : la classe n'hérite pas de PDO.
 * Tous les modèles partagent la même connexion (Database::getConnection()),
 * ce qui permet de faire une transaction sur plusieurs tables
 * (ex. : user + customer_profile), et les identifiants restent dans config/config.php.
 */
abstract class CRUD
{
    // Propriétés définies dans chaque modèle enfant
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];

    // Connexion partagée par tous les modèles
    protected static function db(): PDO
    {
        return Database::getConnection();
    }

    // Retourne toutes les lignes de la table, triées (par défaut selon la clé primaire)
    final public function select($field = null, $order = 'ASC'): array
    {
        // Le nom de colonne ne peut pas être un paramètre préparé : on accepte seulement les colonnes connues.
        if ($field === null || !in_array($field, [$this->primaryKey, ...$this->fillable], true)) {
            $field = $this->primaryKey;
        }
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT * FROM `$this->table` ORDER BY `$field` $order";
        return self::db()->query($sql)->fetchAll();
    }

    // Retourne une seule ligne selon la clé primaire, ou false si elle n'existe pas
    final public function selectId(int|string $value): bool|array
    {
        $sql = "SELECT * FROM `$this->table` WHERE `$this->primaryKey` = :$this->primaryKey";
        $stmt = self::db()->prepare($sql);
        $stmt->bindValue(":$this->primaryKey", $value);
        $stmt->execute();

        return $stmt->fetch() ?: false;
    }

    // Ajoute une ligne. Seuls les champs listés dans $fillable sont enregistrés.
    // Retourne l'id de la nouvelle ligne, ou false en cas d'erreur.
    final public function insert(array $data): int|false
    {
        $data = array_intersect_key($data, array_fill_keys($this->fillable, ''));

        // Vérifie qu'il reste des données à insérer.
        if (empty($data)) {
            return false;
        }

        $fieldName = implode(', ', array_map(fn($key) => "`$key`", array_keys($data)));
        $fieldBindValue = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO `$this->table` ($fieldName) VALUES ($fieldBindValue)";
        $stmt = self::db()->prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        return $stmt->execute() ? (int) self::db()->lastInsertId() : false;
    }

    // Modifie la ligne $id. Seuls les champs listés dans $fillable sont modifiés.
    // Retourne true si la modification a fonctionné, false sinon.
    final public function update(array $data, $id): bool
    {
        $data = array_intersect_key($data, array_fill_keys($this->fillable, ''));

        // Vérifie qu'il reste des données à modifier.
        if (empty($data)) {
            return false;
        }

        $fieldName = implode(', ', array_map(fn($key) => "`$key` = :$key", array_keys($data)));
        $sql = "UPDATE `$this->table` SET $fieldName WHERE `$this->primaryKey` = :$this->primaryKey";
        $stmt = self::db()->prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        $stmt->bindValue(":$this->primaryKey", $id);

        return $stmt->execute();
    }

    // Supprime la ligne $id si elle existe.
    // Retourne true si la suppression a fonctionné, false sinon.
    final public function delete($id): bool
    {
        if (!$this->selectId($id)) {
            return false;
        }

        $sql = "DELETE FROM `$this->table` WHERE `$this->primaryKey` = :$this->primaryKey";
        $stmt = self::db()->prepare($sql);
        $stmt->bindValue(":$this->primaryKey", $id);

        return $stmt->execute();
    }

    // Cherche une ligne où la colonne $field vaut $value (ex. : un courriel).
    // Retourne la ligne trouvée, ou false si aucune ligne ne correspond.
    final public function unique(string $field, string $value): array|bool
    {
        if (!in_array($field, [$this->primaryKey, ...$this->fillable], true)) {
            return false;
        }

        $sql = "SELECT * FROM `$this->table` WHERE `$field` = :$field";
        $stmt = self::db()->prepare($sql);
        $stmt->bindValue(":$field", $value);
        $stmt->execute();

        return $stmt->fetch() ?: false;
    }
}