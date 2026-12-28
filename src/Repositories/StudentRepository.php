<?php
declare(strict_types=1);

namespace App\Repositories;

final class StudentRepository extends CrudRepository
{
    protected string $table = 'students';
    protected array $columns = ['name', 'email', 'password', 'role', 'phone'];

    public function all(): array
    {
        return $this->db->query('SELECT id, name, email, role, phone, created_at FROM students ORDER BY id DESC')->fetchAll();
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM students WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public function options(): array
    {
        return $this->db->query("SELECT id, name FROM students WHERE role = 'student' ORDER BY name")->fetchAll();
    }
}
