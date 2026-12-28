<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\EnrollmentRepository;
use PDO;

final class EnrollmentService extends CrudService
{
    public function __construct(private EnrollmentRepository $enrollments, private PDO $db)
    {
        parent::__construct($enrollments);
    }

    public function all(): array
    {
        return $this->enrollments->allWithNames();
    }

    public function formOptions(): array
    {
        return [
            'classrooms' => $this->enrollments->classroomOptions(),
            'students' => $this->db->query("SELECT id, name FROM students WHERE role = 'student' ORDER BY name")->fetchAll(),
        ];
    }

    public function enroll(int $studentId, int $classroomId, string $status = 'trial', string $notes = ''): int
    {
        $this->db->beginTransaction();
        try {
            $classroom = $this->db->prepare('SELECT capacity FROM classrooms WHERE id = :id FOR UPDATE');
            $classroom->execute(['id' => $classroomId]);
            $capacity = $classroom->fetchColumn();
            if ($capacity === false) {
                throw new \InvalidArgumentException('Lớp học không tồn tại.');
            }
            $this->assertStudentAccount($studentId);
            if ($this->enrollments->hasEnrollment($studentId, $classroomId)) {
                throw new \InvalidArgumentException('Bạn đã đăng ký lớp học này.');
            }
            if (in_array($status, ['trial', 'active'], true) && $this->enrollments->countStudentInClass($classroomId) >= (int) $capacity) {
                throw new \InvalidArgumentException('Lớp đã đủ sĩ số.');
            }
            $id = $this->enrollments->create([
                'student_id' => $studentId,
                'classroom_id' => $classroomId,
                'status' => $status,
                'notes' => trim($notes),
            ]);
            $this->db->commit();
            return $id;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function create(array $data): int
    {
        $studentId = filter_var($data['student_id'] ?? null, FILTER_VALIDATE_INT);
        $classroomId = filter_var($data['classroom_id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($data['status'] ?? 'trial');
        if (!$studentId || !$classroomId || !in_array($status, ['trial', 'active', 'paused', 'finished'], true)) {
            throw new \InvalidArgumentException('Thông tin đăng ký không hợp lệ.');
        }
        return $this->enroll($studentId, $classroomId, $status, (string) ($data['notes'] ?? ''));
    }

    public function forStudent(int $studentId): array
    {
        return $this->enrollments->forStudent($studentId);
    }

    public function update(int $id, array $data): void
    {
        if ($this->enrollments->find($id) === null) {
            throw new \RuntimeException('Không tìm thấy đăng ký cần cập nhật.');
        }
        $studentId = filter_var($data['student_id'] ?? null, FILTER_VALIDATE_INT);
        $classroomId = filter_var($data['classroom_id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($data['status'] ?? '');
        if (!$studentId || !$classroomId || !in_array($status, ['trial', 'active', 'paused', 'finished'], true)) {
            throw new \InvalidArgumentException('Thông tin đăng ký không hợp lệ.');
        }
        $this->db->beginTransaction();
        try {
            $classroom = $this->db->prepare('SELECT capacity FROM classrooms WHERE id = :id FOR UPDATE');
            $classroom->execute(['id' => $classroomId]);
            $capacity = $classroom->fetchColumn();
            if ($capacity === false) {
                throw new \InvalidArgumentException('Lớp học không tồn tại.');
            }
            $this->assertStudentAccount($studentId);
            if ($this->enrollments->hasEnrollmentForOtherId($studentId, $classroomId, $id)) {
                throw new \InvalidArgumentException('Học viên đã đăng ký lớp học này.');
            }
            $count = $this->db->prepare("SELECT COUNT(*) FROM enrollments WHERE classroom_id = :classroom_id AND status IN ('trial', 'active') AND id <> :id");
            $count->execute(['classroom_id' => $classroomId, 'id' => $id]);
            if (in_array($status, ['trial', 'active'], true) && (int) $count->fetchColumn() >= (int) $capacity) {
                throw new \InvalidArgumentException('Lớp đã đủ sĩ số.');
            }
            $this->enrollments->update($id, [
                'student_id' => $studentId,
                'classroom_id' => $classroomId,
                'status' => $status,
                'notes' => trim((string) ($data['notes'] ?? '')),
            ]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    protected function validate(array $data, bool $updating): array
    {
        throw new \LogicException('Enrollment updates are not supported by this service.');
    }

    private function assertStudentAccount(int $studentId): void
    {
        $student = $this->db->prepare("SELECT role FROM students WHERE id = :id");
        $student->execute(['id' => $studentId]);
        if ($student->fetchColumn() !== 'student') {
            throw new \InvalidArgumentException('Chỉ tài khoản học viên mới có thể đăng ký lớp.');
        }
    }
}
