<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\CrudService;

abstract class CrudController
{
    public function __construct(
        protected CrudService $service,
        protected string $title,
        protected string $basePath,
        protected array $fields
    ) {
    }

    public function index(): void
    {
        \App\Support\render('resource/index', [
            'title' => $this->title,
            'basePath' => $this->basePath,
            'fields' => $this->fields,
            'rows' => $this->service->all(),
        ]);
    }

    public function create(): void
    {
        $this->form();
    }

    public function store(): void
    {
        \App\Support\verify_csrf();
        try {
            $this->service->create($_POST);
            \App\Support\flash('success', 'Đã thêm dữ liệu thành công.');
            \App\Support\redirect($this->basePath);
        } catch (\InvalidArgumentException $exception) {
            \App\Support\flash('error', $exception->getMessage());
            \App\Support\redirect($this->basePath . '/create');
        }
    }

    public function edit(): void
    {
        $id = $this->id();
        $row = $this->service->find($id);
        if ($row === null) {
            http_response_code(404);
            echo '404 - Không tìm thấy dữ liệu';
            return;
        }
        $this->form($row);
    }

    public function update(): void
    {
        \App\Support\verify_csrf();
        try {
            $this->service->update($this->id(), $_POST);
            \App\Support\flash('success', 'Đã cập nhật dữ liệu thành công.');
            \App\Support\redirect($this->basePath);
        } catch (\InvalidArgumentException $exception) {
            \App\Support\flash('error', $exception->getMessage());
            \App\Support\redirect($this->basePath . '/' . $this->id() . '/edit');
        }
    }

    public function delete(): void
    {
        \App\Support\verify_csrf();
        try {
            $this->service->delete($this->id());
            \App\Support\flash('success', 'Đã xóa dữ liệu thành công.');
        } catch (\PDOException | \InvalidArgumentException $exception) {
            $message = $exception instanceof \InvalidArgumentException
                ? $exception->getMessage()
                : 'Không thể xóa dữ liệu đang được sử dụng.';
            \App\Support\flash('error', $message);
        }
        \App\Support\redirect($this->basePath);
    }

    protected function form(array $row = []): void
    {
        \App\Support\render('resource/form', [
            'title' => $this->title,
            'basePath' => $this->basePath,
            'fields' => $this->fields,
            'row' => $row,
            'options' => $this->service->formOptions(),
        ]);
    }

    protected function id(): int
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            throw new \InvalidArgumentException('Mã dữ liệu không hợp lệ.');
        }
        return $id;
    }
}
