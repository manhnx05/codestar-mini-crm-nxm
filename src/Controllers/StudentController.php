<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\StudentService;

final class StudentController extends CrudController
{
    public function __construct(StudentService $service)
    {
        parent::__construct($service, 'Học viên', '/students', [
            'name' => ['label' => 'Họ tên'],
            'email' => ['label' => 'Email'],
            'password' => ['label' => 'Mật khẩu', 'type' => 'password', 'hideIndex' => true],
            'phone' => ['label' => 'Điện thoại'],
            'role' => ['label' => 'Vai trò'],
            'created_at' => ['label' => 'Ngày tạo'],
        ]);
    }
}
