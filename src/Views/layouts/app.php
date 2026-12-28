<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="vi" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= \App\Support\e(($title ?? 'Mini CRM') . ' · Codestar') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f8f9fa;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .navbar { background: #ffffff !important; border-bottom: 1px solid #dee2e6; }
        .crm-shell { max-width: 1200px; }
        .table > :not(caption) > * > * { padding: .85rem; }
        .brand-mark { color: #0d6efd; font-weight: 700; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container crm-shell">
        <a class="navbar-brand brand-mark" href="/">Codestar CRM</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="navbar-nav me-auto">
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                        <a class="nav-link" href="/courses">Khóa học</a>
                        <a class="nav-link" href="/classrooms">Lớp học</a>
                        <a class="nav-link" href="/students">Học viên</a>
                        <a class="nav-link" href="/enrollments">Đăng ký</a>
                        <a class="nav-link" href="/reports">Báo cáo</a>
                    <?php else: ?>
                        <a class="nav-link" href="/enrollments">Lớp của tôi</a>
                        <a class="nav-link" href="/enrollments/create">Đăng ký lớp</a>
                    <?php endif; ?>
                </div>
                <span class="navbar-text me-3"><?= \App\Support\e($_SESSION['user']['name'] ?? '') ?></span>
                <form method="post" action="/logout" class="d-inline">
                    <?= \App\Support\csrf_field() ?>
                    <button class="btn btn-outline-primary btn-sm" type="submit">Đăng xuất</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container crm-shell py-4">
    <?php if ($success = \App\Support\flash('success')): ?>
        <div class="alert alert-success"><?= \App\Support\e($success) ?></div>
    <?php endif; ?>
    <?php if ($error = \App\Support\flash('error')): ?>
        <div class="alert alert-danger"><?= \App\Support\e($error) ?></div>
    <?php endif; ?>
    <?php require $viewFile; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
