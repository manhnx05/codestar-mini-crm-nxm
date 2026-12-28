<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ClassroomController;
use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Controllers\HomeController;
use App\Controllers\ReportController;
use App\Controllers\StudentController;
use App\Middlewares\AdminMiddleware;
use App\Middlewares\AuthMiddleware;
use App\Repositories\ClassroomRepository;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ReportRepository;
use App\Repositories\StudentRepository;
use App\Services\AuthService;
use App\Services\ClassroomService;
use App\Services\CourseService;
use App\Services\EnrollmentService;
use App\Services\ReportService;
use App\Services\StudentService;
use App\Support\Database;
use App\Support\Router;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

header('Content-Type: text/html; charset=UTF-8');

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/src/Support/Helpers.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

$logger = new Logger('codestar-crm');
$logger->pushHandler(new StreamHandler(dirname(__DIR__) . '/logs/app.log', Logger::ERROR));

set_exception_handler(static function (Throwable $exception) use ($logger): void {
    $logger->error($exception->getMessage(), ['exception' => $exception]);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Lỗi hệ thống</title><body style="font-family:system-ui;background:#10151f;color:#f3f4f6;padding:3rem"><h1>Đã xảy ra lỗi</h1><p>Hệ thống chưa thể xử lý yêu cầu. Vui lòng thử lại sau.</p><a href="/" style="color:#77aaff">Quay về trang chủ</a></body></html>';
});

try {
    $db = Database::connection();
    $courses = new CourseRepository($db);
    $classrooms = new ClassroomRepository($db);
    $students = new StudentRepository($db);
    $enrollments = new EnrollmentRepository($db);

    $controllers = [
        'HomeController' => new HomeController(),
        'AuthController' => new AuthController(new AuthService($students)),
        'CourseController' => new CourseController(new CourseService($courses)),
        'ClassroomController' => new ClassroomController(new ClassroomService($classrooms, $db)),
        'StudentController' => new StudentController(new StudentService($students)),
        'EnrollmentController' => new EnrollmentController(new EnrollmentService($enrollments, $db)),
        'ReportController' => new ReportController(new ReportService(new ReportRepository($db))),
    ];

    $router = new Router();
    $router->add('GET', '/', 'HomeController@index');
    $router->add('GET', '/login', 'AuthController@loginForm');
    $router->add('POST', '/login', 'AuthController@login');
    $router->add('POST', '/logout', 'AuthController@logout', [AuthMiddleware::class]);

    $auth = [AuthMiddleware::class];
    $admin = [AuthMiddleware::class, AdminMiddleware::class];
    $router->add('GET', '/courses', 'CourseController@index', $admin);
    $router->add('GET', '/courses/create', 'CourseController@create', $admin);
    $router->add('POST', '/courses', 'CourseController@store', $admin);
    $router->add('GET', '/courses/edit', 'CourseController@edit', $admin);
    $router->add('POST', '/courses/update', 'CourseController@update', $admin);
    $router->add('POST', '/courses/delete', 'CourseController@delete', $admin);

    $router->add('GET', '/classrooms', 'ClassroomController@index', $auth);
    $router->add('GET', '/classrooms/create', 'ClassroomController@create', $admin);
    $router->add('POST', '/classrooms', 'ClassroomController@store', $admin);
    $router->add('GET', '/classrooms/edit', 'ClassroomController@edit', $admin);
    $router->add('POST', '/classrooms/update', 'ClassroomController@update', $admin);
    $router->add('POST', '/classrooms/delete', 'ClassroomController@delete', $admin);

    $router->add('GET', '/students', 'StudentController@index', $admin);
    $router->add('GET', '/students/create', 'StudentController@create', $admin);
    $router->add('POST', '/students', 'StudentController@store', $admin);
    $router->add('GET', '/students/edit', 'StudentController@edit', $admin);
    $router->add('POST', '/students/update', 'StudentController@update', $admin);
    $router->add('POST', '/students/delete', 'StudentController@delete', $admin);

    $router->add('GET', '/enrollments', 'EnrollmentController@index', $auth);
    $router->add('GET', '/enrollments/create', 'EnrollmentController@create', $auth);
    $router->add('POST', '/enrollments', 'EnrollmentController@store', $auth);
    $router->add('GET', '/enrollments/edit', 'EnrollmentController@edit', $admin);
    $router->add('POST', '/enrollments/update', 'EnrollmentController@update', $admin);
    $router->add('POST', '/enrollments/delete', 'EnrollmentController@delete', $admin);
    $router->add('GET', '/reports', 'ReportController@index', $admin);

    $router->dispatch($controllers);
} catch (Throwable $exception) {
    if ($exception instanceof App\Support\CsrfException) {
        $logger->warning($exception->getMessage());
    } else {
        $logger->error($exception->getMessage(), ['exception' => $exception]);
    }
    if (!headers_sent()) {
        http_response_code($exception instanceof App\Support\CsrfException ? 400 : 500);
    }
    echo $exception instanceof App\Support\CsrfException
        ? 'Phiên làm việc hết hạn. Vui lòng tải lại trang và thử lại.'
        : 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.';
}
