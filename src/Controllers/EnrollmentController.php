<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\EnrollmentService;

final class EnrollmentController extends CrudController
{
    public function __construct(private EnrollmentService $enrollmentService)
    {
        parent::__construct($enrollmentService, 'Đăng ký lớp', '/enrollments', [
            'student_name' => ['label' => 'Học viên'],
            'course_name' => ['label' => 'Khóa học'],
            'classroom_name' => ['label' => 'Lớp học'],
            'status' => ['label' => 'Trạng thái'],
            'enrolled_at' => ['label' => 'Ngày đăng ký'],
        ]);
    }

    public function index(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'admin') {
            \App\Support\render('enrollments/mine', [
                'title' => 'Lớp học của tôi',
                'enrollments' => $this->enrollmentService->forStudent((int) $_SESSION['user']['id']),
            ]);
            return;
        }
        parent::index();
    }

    public function create(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'admin') {
            $this->form();
            return;
        }
        parent::create();
    }

    public function store(): void
    {
        \App\Support\verify_csrf();
        try {
            $data = $_POST;
            if (($_SESSION['user']['role'] ?? null) !== 'admin') {
                $data['student_id'] = (int) $_SESSION['user']['id'];
                $data['status'] = 'trial';
            }
            $this->enrollmentService->create($data);
            \App\Support\flash('success', 'Đăng ký lớp thành công.');
            \App\Support\redirect('/enrollments');
        } catch (\InvalidArgumentException $exception) {
            \App\Support\flash('error', $exception->getMessage());
            \App\Support\redirect('/enrollments/create');
        }
    }

    public function edit(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'admin') {
            http_response_code(403);
            echo '403 - Bạn không có quyền sửa đăng ký lớp.';
            return;
        }
        $id = $this->id();
        $row = $this->enrollmentService->find($id);
        if ($row === null) {
            http_response_code(404);
            echo '404 - Không tìm thấy dữ liệu';
            return;
        }
        $this->form($row);
    }

    public function update(): void
    {
        if (($_SESSION['user']['role'] ?? null) !== 'admin') {
            http_response_code(403);
            echo '403 - Bạn không có quyền sửa đăng ký lớp.';
            return;
        }
        parent::update();
    }

    protected function form(array $row = []): void
    {
        $options = $this->enrollmentService->formOptions();
        $isAdmin = ($_SESSION['user']['role'] ?? null) === 'admin';
        if (!$isAdmin) {
            unset($options['students']);
        }
        \App\Support\render('resource/form', [
            'title' => isset($row['id']) ? 'Đăng ký lớp' : 'Đăng ký lớp mới',
            'basePath' => '/enrollments',
            'fields' => $isAdmin ? [
                'student_id' => ['label' => 'Học viên', 'type' => 'select', 'options' => 'students'],
                'classroom_id' => ['label' => 'Lớp học', 'type' => 'select', 'options' => 'classrooms'],
                'status' => ['label' => 'Trạng thái', 'type' => 'select', 'values' => ['trial' => 'Học thử', 'active' => 'Đang học', 'paused' => 'Tạm dừng', 'finished' => 'Hoàn thành']],
                'notes' => ['label' => 'Ghi chú'],
            ] : [
                'classroom_id' => ['label' => 'Lớp học', 'type' => 'select', 'options' => 'classrooms'],
                'notes' => ['label' => 'Ghi chú'],
            ],
            'row' => $row,
            'options' => $options,
        ]);
    }
}
