<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/webnghenhac/assets/uploads/css/account/login.css">

</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card text-white custom-card p-4">
                    <div class="card-body text-center">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($_SESSION['error']); ?>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>

                        <form action="/webnghenhac/account/checkLogin" method="post">
                            <h2 class="fw-bold text-uppercase">Đăng Nhập</h2>
                            <p class="text-white-50 mb-4">Hãy nhập tài khoản để tận hưởng âm nhạc!</p>

                            <div class="input-group" style="margin-bottom: 1.5rem;">
                                <span class="input-group-text"><i class="fa fa-user"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                            </div>

                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword" style="border-radius: 5px;">
                                    <i class="fa fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>

                            <p class="small mb-3">
                            <div class="forgot-password-container">
                                <a href="forgot_password.php" class="text-white-50" href="#">Quên mật khẩu?</a>
                            </div>
                            </p>

                            <button class="btn btn-outline-light btn-lg px-5" type="submit">Đăng Nhập</button>

                            <div class="d-flex justify-content-center mt-3">
                                <a href="#" class="text-white mx-2"><i class="fab fa-facebook-f fa-lg"></i></a>
                                <a href="#" class="text-white mx-2"><i class="fab fa-twitter fa-lg"></i></a>
                                <a href="#" class="text-white mx-2"><i class="fab fa-google fa-lg"></i></a>
                            </div>
                        </form>

                        <p class="mt-4">Chưa có tài khoản? <a href="/webnghenhac/account/register" class="text-white-50 fw-bold">Đăng Ký Ngay</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });
</script>