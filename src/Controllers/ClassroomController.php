<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\ClassroomService;

final class ClassroomController extends CrudController
{
    public function __construct(ClassroomService $service)
    {
        parent::__construct($service, 'Lớp học', '/classrooms', [
            'name' => ['label' => 'Lớp học'],
            'course_id' => ['label' => 'Khóa học', 'type' => 'select', 'options' => 'courses', 'display' => 'course_name'],
            'start_date' => ['label' => 'Ngày bắt đầu'],
            'end_date' => ['label' => 'Ngày kết thúc'],
            'capacity' => ['label' => 'Sĩ số tối đa'],
        ]);
    }

    public function index(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'admin') {
            \App\Support\redirect('/enrollments');
        }
        parent::index();
    }
}
