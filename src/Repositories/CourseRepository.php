<?php
declare(strict_types=1);

namespace App\Repositories;

final class CourseRepository extends CrudRepository
{
    protected string $table = 'courses';
    protected array $columns = ['name', 'description', 'tuition'];
}
