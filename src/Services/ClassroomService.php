<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\ClassroomRepository;
use PDO;

final class ClassroomService extends CrudService
{
    public function __construct(ClassroomRepository $repository, private PDO $db)
    {
        parent::__construct($repository);
    }

    public function all(): array
    {
        return ($this->repository)->allWithCourse();
    }

    public function formOptions(): array
    {
        return ['courses' => $this->db->query('SELECT id, name FROM courses ORDER BY name')->fetchAll()];
    }

    protected function validate(array $data, bool $updating): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $courseId = filter_var($data['course_id'] ?? null, FILTER_VALIDATE_INT);
        $capacity = filter_var($data['capacity'] ?? null, FILTER_VALIDATE_INT);
        $start = (string) ($data['start_date'] ?? '');
        $end = (string) ($data['end_date'] ?? '');
        if ($name === '' || !$courseId || !$capacity || $capacity < 1 || $capacity > 32767) {
            throw new \InvalidArgumentException('Vui lòng nhập tên lớp, khóa học và sĩ số hợp lệ.');
        }
        if (!$this->dateIsValid($start) || !$this->dateIsValid($end) || $end < $start) {
            throw new \InvalidArgumentException('Ngày kết thúc phải hợp lệ và không trước ngày bắt đầu.');
        }
        return ['course_id' => $courseId, 'name' => $name, 'start_date' => $start, 'end_date' => $end, 'capacity' => $capacity];
    }

    private function dateIsValid(string $date): bool
    {
        $parsed = \DateTime::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
