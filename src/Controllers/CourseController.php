<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\CourseService;

final class CourseController extends CrudController
{
    public function __construct(CourseService $service)
    {
        parent::__construct($service, 'Khóa học', '/courses', [
            'name' => ['label' => 'Tên khóa học'],
            'description' => ['label' => 'Mô tả'],
            'tuition' => ['label' => 'Học phí', 'format' => 'money'],
        ]);
    }
}
