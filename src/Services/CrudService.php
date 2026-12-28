<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\CrudRepository;

abstract class CrudService
{
    public function __construct(protected CrudRepository $repository)
    {
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function find(int $id): ?array
    {
        return $this->repository->find($id);
    }

    public function create(array $data): int
    {
        return $this->repository->create($this->validate($data, false));
    }

    public function update(int $id, array $data): void
    {
        if ($this->find($id) === null) {
            throw new \RuntimeException('Không tìm thấy dữ liệu cần cập nhật.');
        }
        $this->repository->update($id, $this->validate($data, true));
    }

    public function delete(int $id): void
    {
        if ($this->find($id) === null) {
            throw new \RuntimeException('Không tìm thấy dữ liệu cần xóa.');
        }
        $this->repository->delete($id);
    }

    public function formOptions(): array
    {
        return [];
    }

    abstract protected function validate(array $data, bool $updating): array;
}
