<?php
declare(strict_types=1);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1"><?= \App\Support\e($title) ?></h1>
        <p class="text-muted mb-0">Danh sách dữ liệu trong hệ thống.</p>
    </div>
    <a class="btn btn-primary" href="<?= \App\Support\e($basePath) ?>/create">+ Thêm mới</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <?php foreach ($fields as $field => $definition): ?>
                    <?php if (empty($definition['hideIndex'])): ?><th><?= \App\Support\e($definition['label']) ?></th><?php endif; ?>
                <?php endforeach; ?>
                <th class="text-end">Thao tác</th>
            </tr></thead>
            <tbody>
            <?php if ($rows === []): ?>
                <tr><td colspan="<?= count(array_filter($fields, static fn (array $definition): bool => empty($definition['hideIndex']))) + 1 ?>" class="text-center text-muted py-5">Chưa có dữ liệu.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($fields as $field => $definition):
                        if (!empty($definition['hideIndex'])) {
                            continue;
                        }
                        $value = $row[$definition['display'] ?? $field] ?? '';
                        if (($definition['format'] ?? '') === 'money') {
                            $value = number_format((float) $value, 0, ',', '.') . ' đ';
                        }
                    ?>
                        <td><?= \App\Support\e($value) ?></td>
                    <?php endforeach; ?>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-info" href="<?= \App\Support\e($basePath) ?>/edit?id=<?= (int) $row['id'] ?>">Sửa</a>
                        <form class="d-inline" method="post" action="<?= \App\Support\e($basePath) ?>/delete?id=<?= (int) $row['id'] ?>" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
                            <?= \App\Support\csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
