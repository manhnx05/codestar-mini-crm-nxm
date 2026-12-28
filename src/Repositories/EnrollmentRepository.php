<?php
declare(strict_types=1);

namespace App\Repositories;

final class EnrollmentRepository extends CrudRepository
{
    protected string $table = 'enrollments';
    protected array $columns = ['student_id', 'classroom_id', 'status', 'notes'];

    public function allWithNames(): array
    {
        return $this->db->query('SELECT e.*, s.name AS student_name, cr.name AS classroom_name, c.name AS course_name FROM enrollments e JOIN students s ON s.id = e.student_id JOIN classrooms cr ON cr.id = e.classroom_id JOIN courses c ON c.id = cr.course_id ORDER BY e.id DESC')->fetchAll();
    }

    public function forStudent(int $studentId): array
    {
        $statement = $this->db->prepare('SELECT e.*, cr.name AS classroom_name, cr.start_date, cr.end_date, c.name AS course_name, c.tuition FROM enrollments e JOIN classrooms cr ON cr.id = e.classroom_id JOIN courses c ON c.id = cr.course_id WHERE e.student_id = :student_id ORDER BY e.enrolled_at DESC');
        $statement->execute(['student_id' => $studentId]);
        return $statement->fetchAll();
    }

    public function classroomOptions(): array
    {
        return $this->db->query('SELECT cr.id, cr.name, cr.capacity, c.name AS course_name FROM classrooms cr JOIN courses c ON c.id = cr.course_id ORDER BY cr.start_date DESC')->fetchAll();
    }

    public function countStudentInClass(int $classroomId): int
    {
        $statement = $this->db->prepare("SELECT COUNT(*) FROM enrollments WHERE classroom_id = :classroom_id AND status IN ('trial', 'active')");
        $statement->execute(['classroom_id' => $classroomId]);
        return (int) $statement->fetchColumn();
    }

    public function hasEnrollment(int $studentId, int $classroomId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM enrollments WHERE student_id = :student_id AND classroom_id = :classroom_id');
        $statement->execute(['student_id' => $studentId, 'classroom_id' => $classroomId]);
        return $statement->fetchColumn() !== false;
    }

    public function hasEnrollmentForOtherId(int $studentId, int $classroomId, int $excludeId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM enrollments WHERE student_id = :student_id AND classroom_id = :classroom_id AND id <> :exclude_id');
        $statement->execute(['student_id' => $studentId, 'classroom_id' => $classroomId, 'exclude_id' => $excludeId]);
        return $statement->fetchColumn() !== false;
    }
}
