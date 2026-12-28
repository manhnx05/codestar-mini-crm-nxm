<?php
declare(strict_types=1);

namespace App\Services;

final class CourseService extends CrudService
{
    protected function validate(array $data, bool $updating): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $tuition = $data['tuition'] ?? '';
        if (preg_match('/^.{1,150}$/us', $name) !== 1) {
            throw new \InvalidArgumentException('Tên khóa học là bắt buộc và tối đa 150 ký tự.');
        }
        if (!is_numeric($tuition) || (float) $tuition < 0 || (float) $tuition > 99999999.99) {
            throw new \InvalidArgumentException('Học phí phải là số không âm hợp lệ.');
        }
        return ['name' => $name, 'description' => trim((string) ($data['description'] ?? '')), 'tuition' => number_format((float) $tuition, 2, '.', '')];
    }
}
