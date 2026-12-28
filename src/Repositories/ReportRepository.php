<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ReportRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function classroomSummary(): array
    {
        $sql = "SELECT cr.id, cr.name AS classroom_name, c.name AS course_name, c.tuition,
                       cr.capacity, COUNT(e.id) AS enrollment_count,
                       COALESCE(SUM(CASE WHEN e.status IN ('trial', 'active') THEN c.tuition ELSE 0 END), 0) AS expected_revenue
                FROM classrooms cr
                JOIN courses c ON c.id = cr.course_id
                LEFT JOIN enrollments e ON e.classroom_id = cr.id
                GROUP BY cr.id, cr.name, c.name, c.tuition, cr.capacity
                ORDER BY cr.start_date DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
