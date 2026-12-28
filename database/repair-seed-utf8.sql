-- Repair only the original seed values imported by a latin1 client.
SET NAMES utf8mb4;
USE codestar_crm;

CREATE TEMPORARY TABLE seed_text (
    field_name VARCHAR(32) NOT NULL,
    row_id BIGINT UNSIGNED NOT NULL,
    correct_text VARCHAR(150) CHARACTER SET utf8mb4 NOT NULL,
    broken_bytes VARBINARY(1000),
    PRIMARY KEY (field_name, row_id)
);

INSERT INTO seed_text (field_name, row_id, correct_text) VALUES
('students.name', 1, 'Quản trị viên'),
('students.name', 2, 'Nguyễn An'),
('students.name', 3, 'Trần Bình'),
('students.name', 4, 'Lê Chi'),
('courses.name', 1, 'PHP nền tảng'),
('courses.name', 2, 'MySQL thực chiến'),
('courses.name', 3, 'Frontend căn bản'),
('courses.description', 1, 'Lập trình PHP, PDO và ứng dụng web.'),
('courses.description', 2, 'Thiết kế dữ liệu và truy vấn MySQL.'),
('courses.description', 3, 'HTML, CSS và JavaScript.'),
('courses.description', 4, 'Container hóa ứng dụng thực tế.'),
('classrooms.name', 2, 'PHP-02 (chưa có học viên)'),
('enrollments.notes', 1, 'Đã hoàn thành bài kiểm tra đầu vào'),
('enrollments.notes', 2, 'Học thử tuần đầu'),
('enrollments.notes', 3, 'Tạm bảo lưu'),
('enrollments.notes', 4, 'Đã hoàn tất khóa học'),
('enrollments.notes', 7, 'Chờ lịch học phù hợp'),
('enrollments.notes', 8, 'Hoàn thành');

-- Reproduce the old import in memory to compare exact bytes before writing.
UPDATE seed_text
SET broken_bytes = CONVERT(CONVERT(CAST(correct_text AS BINARY) USING latin1) USING utf8mb4);

START TRANSACTION;

UPDATE students s JOIN seed_text t ON t.field_name = 'students.name' AND t.row_id = s.id
SET s.name = t.correct_text, s.updated_at = s.updated_at
WHERE CAST(s.name AS BINARY) = t.broken_bytes;

UPDATE courses c JOIN seed_text t ON t.field_name = 'courses.name' AND t.row_id = c.id
SET c.name = t.correct_text, c.updated_at = c.updated_at
WHERE CAST(c.name AS BINARY) = t.broken_bytes;

UPDATE courses c JOIN seed_text t ON t.field_name = 'courses.description' AND t.row_id = c.id
SET c.description = t.correct_text, c.updated_at = c.updated_at
WHERE CAST(c.description AS BINARY) = t.broken_bytes;

UPDATE classrooms c JOIN seed_text t ON t.field_name = 'classrooms.name' AND t.row_id = c.id
SET c.name = t.correct_text, c.updated_at = c.updated_at
WHERE CAST(c.name AS BINARY) = t.broken_bytes;

UPDATE enrollments e JOIN seed_text t ON t.field_name = 'enrollments.notes' AND t.row_id = e.id
SET e.notes = t.correct_text, e.updated_at = e.updated_at
WHERE CAST(e.notes AS BINARY) = t.broken_bytes;

COMMIT;
DROP TEMPORARY TABLE seed_text;
