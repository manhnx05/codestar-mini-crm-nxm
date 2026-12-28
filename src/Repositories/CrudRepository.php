<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

abstract class CrudRepository
{
    protected string $table;
    protected array $columns;

    public function __construct(protected PDO $db)
    {
    }

    public function all(): array
    {
        $statement = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $data): int
    {
        $values = array_intersect_key($data, array_flip($this->columns));
        $fields = array_keys($values);
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ') VALUES (:' . implode(', :', $fields) . ')';
        $statement = $this->db->prepare($sql);
        $statement->execute($values);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $values = array_intersect_key($data, array_flip($this->columns));
        if ($values === []) {
            return;
        }
        $sets = [];
        foreach (array_keys($values) as $field) {
            $sets[] = $field . ' = :' . $field;
        }
        $values['id'] = $id;
        $statement = $this->db->prepare("UPDATE {$this->table} SET " . implode(', ', $sets) . ' WHERE id = :id');
        $statement->execute($values);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $statement->execute(['id' => $id]);
    }
}
