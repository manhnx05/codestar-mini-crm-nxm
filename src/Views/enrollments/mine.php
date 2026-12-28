<?php
declare(strict_types=1);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h1 class="h3 mb-1">Lớp học của tôi</h1><p class="text-muted mb-0">Chỉ hiển thị các lớp bạn đã đăng ký.</p></div>
    <a class="btn btn-primary" href="/enrollments/create">+ Đăng ký lớp mới</a>
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Khóa học</th><th>Lớp học</th><th>Thời gian</th><th>Trạng thái</th><th>Học phí</th></tr></thead>
        <tbody>
        <?php if ($enrollments === []): ?><tr><td colspan="5" class="text-center text-muted py-5">Bạn chưa đăng ký lớp nào.</td></tr><?php endif; ?>
        <?php foreach ($enrollments as $enrollment): ?>
            <tr>
                <td><?= \App\Support\e($enrollment['course_name']) ?></td>
                <td><?= \App\Support\e($enrollment['classroom_name']) ?></td>
                <td><?= \App\Support\e($enrollment['start_date']) ?> – <?= \App\Support\e($enrollment['end_date']) ?></td>
                <td><span class="badge text-bg-info"><?= \App\Support\e($enrollment['status']) ?></span></td>
                <td><?= \App\Support\e(number_format((float) $enrollment['tuition'], 0, ',', '.')) ?> đ</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>
