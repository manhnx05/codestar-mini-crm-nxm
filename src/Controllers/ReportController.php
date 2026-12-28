<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\ReportService;

final class ReportController
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(): void
    {
        \App\Support\render('reports/index', [
            'title' => 'Báo cáo lớp học',
            'rows' => $this->reports->classroomSummary(),
        ]);
    }
}
