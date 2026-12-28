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
        if (($_SESSION['user']['role'] ?? '') === 'admin') {
            \App\Support\redirect('/courses');
        }
        \App\Support\render('home', ['title' => 'Codestar CRM']);
    }
}
