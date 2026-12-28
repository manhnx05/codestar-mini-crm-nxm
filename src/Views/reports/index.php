<?php
declare(strict_types=1);
?>
<div class="mb-4"><h1 class="h3 mb-1">Báo cáo lớp học</h1><p class="text-muted mb-0">Sĩ số và doanh thu dự kiến theo lớp.</p></div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Khóa học</th><th>Lớp học</th><th>Sĩ số đăng ký</th><th>Sức chứa</th><th>Học phí</th><th>Doanh thu dự kiến</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= \App\Support\e($row['course_name']) ?></td>
                <td><?= \App\Support\e($row['classroom_name']) ?></td>
                <td><?= (int) $row['enrollment_count'] ?></td>
                <td><?= (int) $row['capacity'] ?></td>
                <td><?= \App\Support\e(number_format((float) $row['tuition'], 0, ',', '.')) ?> đ</td>
                <td class="fw-semibold text-success"><?= \App\Support\e(number_format((float) $row['expected_revenue'], 0, ',', '.')) ?> đ</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>
