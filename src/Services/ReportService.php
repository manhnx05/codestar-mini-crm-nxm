<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\ReportRepository;

final class ReportService
{
    public function __construct(private ReportRepository $reports)
    {
    }

    public function classroomSummary(): array
    {
        return $this->reports->classroomSummary();
    }
}
