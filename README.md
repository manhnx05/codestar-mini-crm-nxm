# Codestar Mini CRM

Mini CRM quản lý khóa học, lớp học, học viên và đăng ký lớp, viết bằng PHP 8.2 thuần theo mô hình MVC/MVCS, PDO và MySQL 8. Giao diện sử dụng Bootstrap 5 qua CDN.

## ERD

```mermaid
erDiagram
    COURSES ||--o{ CLASSROOMS : offers
    CLASSROOMS ||--o{ ENROLLMENTS : has
    STUDENTS ||--o{ ENROLLMENTS : registers

    COURSES {
        bigint id PK
        varchar name UK
        text description
        decimal tuition
        timestamp created_at
        timestamp updated_at
    }
    CLASSROOMS {
        bigint id PK
        bigint course_id FK
        varchar name
        date start_date
        date end_date
        smallint capacity
        timestamp created_at
        timestamp updated_at
    }
    STUDENTS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        enum role
        varchar phone
        timestamp created_at
        timestamp updated_at
    }
    ENROLLMENTS {
        bigint id PK
        bigint student_id FK
        bigint classroom_id FK
        enum status
        timestamp enrolled_at
        varchar notes
        timestamp created_at
        timestamp updated_at
    }
```

Tài khoản quản trị được lưu trong `students` với `role=admin`; các tài khoản học viên dùng `role=student`. Mỗi cặp học viên/lớp chỉ có thể đăng ký một lần.

## Chạy bằng Docker

Yêu cầu Docker Desktop có Docker Compose.

1. Clone repo và mở thư mục `codestar-mini-crm-nxm`.
2. `.env` chỉ dùng ở máy local. Nếu chưa có tệp này, sao chép `.env.example` thành `.env` bằng lệnh PowerShell `Copy-Item .env.example .env`.
3. Khởi động ứng dụng (nếu cổng `8765` đang bận, đổi `APP_PORT` trong `.env` sang cổng trống và mở địa chỉ tương ứng):

   ```bash
   docker compose up --build -d
   ```

4. Mở `APP_URL` (mặc định [http://localhost:8765](http://localhost:8765)) và đăng nhập bằng một tài khoản bên dưới.
5. Xem trạng thái/log khi cần:

   ```bash
   docker compose ps
   docker compose logs -f app
   docker compose logs -f db
   ```

MySQL chỉ được expose bên trong mạng Docker tại `db:3306`, tránh xung đột cổng máy host; ứng dụng PHP tự kết nối qua địa chỉ này. `schema.sql` và `seed.sql` được import tự động khi volume MySQL được tạo lần đầu. Nếu thay đổi file SQL và muốn khởi tạo lại toàn bộ dữ liệu local, chạy `docker compose down -v` rồi `docker compose up --build -d`; thao tác này xóa volume database hiện tại.

### Sửa tiếng Việt trong dữ liệu mẫu cũ

Các tệp SQL khai báo `SET NAMES utf8mb4` để MySQL đọc đúng tiếng Việt khi khởi tạo. Nếu đã tạo volume trước bản sửa và tên khóa học hoặc học viên bị lỗi dấu, chạy lệnh sau từ thư mục dự án trong PowerShell. Giữ nguyên volume hiện tại.

```powershell
& {
    $OutputEncoding = [System.Text.UTF8Encoding]::new($false)
    Get-Content -Raw -Encoding UTF8 database/repair-seed-utf8.sql |
        docker compose exec -T db sh -c 'MYSQL_PWD=$MYSQL_PASSWORD mysql -u$MYSQL_USER $MYSQL_DATABASE'
}
```

Script chỉ sửa từng trường có đúng ID và nội dung mẫu bị đọc nhầm bằng `latin1`. Các trường đã chỉnh sửa được giữ nguyên. Đăng xuất rồi đăng nhập lại để cập nhật tên trong phiên hiện tại.

## Tài khoản đăng nhập thử

Mật khẩu ban đầu của tất cả tài khoản seed là `password` (được lưu bằng bcrypt qua `password_hash`).

| Vai trò | Email | Mật khẩu |
| --- | --- | --- |
| Admin | `admin@codestar.vn` | `password` |
| Học viên | `an@codestar.vn` | `password` |
| Học viên | `binh@codestar.vn` | `password` |
| Học viên | `chi@codestar.vn` | `password` |

Đổi mật khẩu seed trước khi triển khai môi trường thật.

## Chức năng

- Admin quản lý CRUD khóa học, lớp học, hồ sơ học viên và đăng ký; xem báo cáo sĩ số/doanh thu dự kiến.
- Học viên chỉ xem đăng ký của chính mình và có thể đăng ký lớp mới. Lớp đầy hoặc lớp đã đăng ký sẽ bị từ chối.
- Báo cáo dùng `LEFT JOIN`, vì vậy lớp chưa có đăng ký vẫn hiển thị với sĩ số bằng 0.
- Các form POST có CSRF token; dữ liệu hiển thị được escape bằng `e()`. PDO dùng prepared statements và exceptions.
- Các route quản trị được chặn phía server bằng middleware; học viên đăng nhập nhưng truy cập route quản trị sẽ nhận HTTP 403.
- Lỗi ứng dụng được ghi vào `logs/app.log`; giao diện chỉ nhận thông báo thân thiện.

## Cấu trúc chính

```text
database/   schema và dữ liệu seed
public/     Front Controller và rewrite rule
src/
  Controllers/
  Middlewares/
  Repositories/
  Services/
  Support/
  Views/
logs/       log ứng dụng
```
