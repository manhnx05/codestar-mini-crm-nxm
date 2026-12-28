<?php
declare(strict_types=1);
?>
<div class="row justify-content-center py-lg-5">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow">
            <div class="card-body p-4 p-lg-5">
                <p class="text-primary text-uppercase small fw-bold mb-2">Mini CRM lớp học</p>
                <h1 class="h3 mb-2">Đăng nhập</h1>
                <p class="text-muted mb-4">Quản lý khóa học, lớp học và đăng ký của bạn.</p>
                <form method="post" action="/login">
                    <?= \App\Support\csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" autocomplete="username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Mật khẩu</label>
                        <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
                </form>
                <p class="small text-muted mt-4 mb-0">Tài khoản thử nghiệm: admin@codestar.vn / password</p>
            </div>
        </div>
    </div>
</div>
