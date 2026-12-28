<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\StudentRepository;

final class StudentService extends CrudService
{
    public function __construct(private StudentRepository $students)
    {
        parent::__construct($students);
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        parent::update($id, $data);
    }

    public function delete(int $id): void
    {
        $student = $this->students->find($id);
        if (($student['role'] ?? null) === 'admin') {
            throw new \InvalidArgumentException('Không thể xóa tài khoản quản trị.');
        }
        parent::delete($id);
    }

    protected function validate(array $data, bool $updating): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('Vui lòng nhập họ tên và email hợp lệ.');
        }
        $existing = $this->students->findByEmail($email);
        if ($existing !== null && (int) $existing['id'] !== (int) ($data['id'] ?? 0)) {
            throw new \InvalidArgumentException('Email này đã được sử dụng.');
        }
        $role = 'student';
        if ($updating) {
            $existingStudent = $this->students->find((int) ($data['id'] ?? 0));
            $role = (string) ($existingStudent['role'] ?? 'student');
        }
        $result = ['name' => $name, 'email' => $email, 'phone' => trim((string) ($data['phone'] ?? '')), 'role' => $role];
        if ($password !== '') {
            if (strlen($password) < 8) {
                throw new \InvalidArgumentException('Mật khẩu phải có ít nhất 8 ký tự.');
            }
            $result['password'] = password_hash($password, PASSWORD_DEFAULT);
        } elseif (!$updating) {
            throw new \InvalidArgumentException('Mật khẩu là bắt buộc và phải có ít nhất 8 ký tự.');
        }
        return $result;
    }
}
