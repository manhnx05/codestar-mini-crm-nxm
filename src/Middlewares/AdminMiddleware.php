<?php
declare(strict_types=1);

namespace App\Middlewares;

final class AdminMiddleware
{
    public function handle(callable $next): mixed
    {
        if (($_SESSION['user']['role'] ?? null) !== 'admin') {
            http_response_code(403);
            echo '403 - Bạn không có quyền truy cập chức năng quản trị.';
            return null;
        }
        return $next();
    }
}
