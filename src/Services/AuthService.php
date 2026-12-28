<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\StudentRepository;

final class AuthService
{
    public function __construct(private StudentRepository $students)
    {
    }

    public function login(string $email, string $password): bool
    {
        $student = $this->students->findByEmail(trim($email));
        if ($student === null || !password_verify($password, $student['password'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $student['id'],
            'name' => $student['name'],
            'email' => $student['email'],
            'role' => $student['role'],
        ];
        return true;
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
