<?php

namespace App\Application\Abstract;

use App\ExceptionFound\ExceptionFound;
use PDO;

abstract class AbstractRepository {

    protected $pdo;
    protected $table = null;
    protected $class = null;

    public function __construct(PDO $pdo)
    {
        if($this->table === null) {
            throw new \Exception("La class " . get_class($this) . " n'a pas de propriété \$table");  
        }
        if($this->class === null) {
            throw new \Exception("La class " . get_class($this) . " n'a pas de propriété \$class");  
        }
        $this->pdo = $pdo;
    }

    /**
     * @return array
     */
    public function findAll(): array {
        $sql = "SELECT * FROM {$this->table}";
        return $this->pdo->query($sql, PDO::FETCH_CLASS, $this->class)->fetchAll();
    }

    /**
     * @param int $id
     * @throws ExceptionFound
     */
    public function find(int $id) // On enlève le type de retour car ici on ne peut pas le charger dynamiquement
    {
        $query = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $query->execute(['id' => $id]);
        $query->setFetchMode(PDO::FETCH_CLASS, $this->class);
        $result = $query->fetch();
        if($result === false) {
            throw new ExceptionFound($this->table, $id);
        }
        return $result;
    }

    /**
     * @param int $id
     * @throws \Exception
     * @return void
     */
    public function delete(int $id): void {
        $query = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $ok = $query->execute(['id' => $id]);
        if($ok === false) {
            throw new \Exception("Impossible de supprimer l'enregistrement $id dans la table {$this->table}");
        }
    }

    /**
     * Permet de vérifier si une valeur existe dans un champ
     * @param string $field Le champ à rechercher
     * @param mixed $value La valeur associé au champ
     */
    public function exists(string $field, $value, ?int $except = null): bool 
    {
        $sql = "SELECT COUNT(id) FROM {$this->table} WHERE $field = ?";
        $par = [$value];
        if($except !== null) {
            $sql .= " AND id != ?";
            $par[] = $except;
        }
        $query = $this->pdo->prepare($sql);
        $query->execute($par);
        return (int)$query->fetch(PDO::FETCH_NUM)[0] > 0; 
    }

}