<?php
if (isset($errors)) {
    echo "<ul>";
    foreach ($errors as $err) {
        echo "<li class='text-danger'>$err</li>";
    }
    echo "</ul>";
}
?>

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card text-white custom-card mx-auto">
        <div class="card-body p-5 text-center">
            <h2 class="fw-bold text-uppercase">Đăng Ký</h2>
            <p class="text-white-50 mb-4">Vui lòng điền thông tin để tạo tài khoản!</p>

            <form class="user" action="/webnghenhac/account/save" method="post">
                <div class="form-group">
                    <input type="text" class="form-control form-control-user input-custom mb-3" id="username" name="username" placeholder="Tên đăng nhập" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control form-control-user input-custom mb-3" id="fullname" name="fullname" placeholder="Họ và tên" required>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control form-control-user input-custom mb-3" id="email" name="email" placeholder="gmail.com" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control form-control-user input-custom mb-3" id="password" name="password" placeholder="Mật khẩu" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control form-control-user input-custom mb-4" id="confirmpassword" name="confirmpassword" placeholder="Xác nhận mật khẩu" required>
                </div>
                <button class="btn btn-primary btn-lg w-100 py-2 mt-2" type="submit">Đăng Ký</button>
            </form>

            <div class="mt-4">
                <p class="mb-0">Đã có tài khoản? <a href="/webnghenhac/app/views/account/login.php" class="fw-bold text-uppercase ">Đăng nhập</a></p>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/account/register.css">