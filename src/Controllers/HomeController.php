<?php
declare(strict_types=1);

namespace App\Controllers;

final class HomeController
{
    public function index(): void
    {
        if (empty($_SESSION['user'])) {
            \App\Support\redirect('/login');
        }
        \App\Support\redirect(($_SESSION['user']['role'] ?? '') === 'admin' ? '/courses' : '/enrollments');
    }
}
