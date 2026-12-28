<?php
declare(strict_types=1);

namespace App\Middlewares;

final class AuthMiddleware
{
    public function handle(callable $next): mixed
    {
        if (empty($_SESSION['user'])) {
            \App\Support\flash('error', 'Vui lòng đăng nhập để tiếp tục.');
            \App\Support\redirect('/login');
        }
        return $next();
    }
}
