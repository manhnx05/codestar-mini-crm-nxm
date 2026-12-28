<?php
declare(strict_types=1);

namespace App\Repositories;

final class ClassroomRepository extends CrudRepository
{
    protected string $table = 'classrooms';
    protected array $columns = ['course_id', 'name', 'start_date', 'end_date', 'capacity'];

    public function allWithCourse(): array
    {
        return $this->db->query('SELECT cr.*, c.name AS course_name FROM classrooms cr JOIN courses c ON c.id = cr.course_id ORDER BY cr.start_date DESC')->fetchAll();
    }

    public function options(): array
    {
        return $this->db->query('SELECT id, name FROM classrooms ORDER BY name')->fetchAll();
    }
}
