<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;

final class AuthController
{
    public function __construct(private AuthService $auth)
    {
    }

    public function loginForm(): void
    {
        \App\Support\render('auth/login', ['title' => 'Đăng nhập']);
    }

    public function login(): void
    {
        \App\Support\verify_csrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($this->auth->login($email, $password)) {
            \App\Support\flash('success', 'Đăng nhập thành công. Chào mừng bạn!');
            \App\Support\redirect(($_SESSION['user']['role'] ?? '') === 'admin' ? '/courses' : '/enrollments');
        }
        \App\Support\flash('error', 'Email hoặc mật khẩu không chính xác.');
        \App\Support\redirect('/login');
    }

    public function logout(): void
    {
        \App\Support\verify_csrf();
        $this->auth->logout();
        \App\Support\flash('success', 'Bạn đã đăng xuất.');
        \App\Support\redirect('/login');
    }
}
