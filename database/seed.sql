-- The Docker mysql client can default to latin1 even on a utf8mb4 server.
SET NAMES utf8mb4;
USE codestar_crm;

-- Password for every seeded account: password
INSERT INTO students (name, email, password, role, phone) VALUES
('Quản trị viên', 'admin@codestar.vn', '$2y$12$OdKOG.H9fP4JJvCk05oB7.aI6HEV7S3by5WYrjEvtFBKB8z4DKtpK', 'admin', '0900000000'),
('Nguyễn An', 'an@codestar.vn', '$2y$12$OdKOG.H9fP4JJvCk05oB7.aI6HEV7S3by5WYrjEvtFBKB8z4DKtpK', 'student', '0901000001'),
('Trần Bình', 'binh@codestar.vn', '$2y$12$OdKOG.H9fP4JJvCk05oB7.aI6HEV7S3by5WYrjEvtFBKB8z4DKtpK', 'student', '0901000002'),
('Lê Chi', 'chi@codestar.vn', '$2y$12$OdKOG.H9fP4JJvCk05oB7.aI6HEV7S3by5WYrjEvtFBKB8z4DKtpK', 'student', '0901000003');

INSERT INTO courses (name, description, tuition) VALUES
('PHP nền tảng', 'Lập trình PHP, PDO và ứng dụng web.', 2500000.00),
('MySQL thực chiến', 'Thiết kế dữ liệu và truy vấn MySQL.', 1800000.00),
('Frontend căn bản', 'HTML, CSS và JavaScript.', 2200000.00),
('Docker cho Developer', 'Container hóa ứng dụng thực tế.', 1500000.00);

INSERT INTO classrooms (course_id, name, start_date, end_date, capacity) VALUES
(1, 'PHP-01', '2026-01-05', '2026-03-30', 20),
(1, 'PHP-02 (chưa có học viên)', '2026-07-01', '2026-09-30', 18),
(2, 'SQL-01', '2026-02-01', '2026-04-30', 15),
(3, 'FE-01', '2026-03-01', '2026-05-31', 20),
(4, 'DOCKER-01', '2026-04-01', '2026-05-15', 12);

INSERT INTO enrollments (student_id, classroom_id, status, notes) VALUES
(2, 1, 'active', 'Đã hoàn thành bài kiểm tra đầu vào'),
(3, 1, 'trial', 'Học thử tuần đầu'),
(4, 1, 'paused', 'Tạm bảo lưu'),
(2, 3, 'finished', 'Đã hoàn tất khóa học'),
(3, 3, 'active', NULL),
(4, 4, 'trial', NULL),
(2, 4, 'paused', 'Chờ lịch học phù hợp'),
(3, 5, 'finished', 'Hoàn thành');
