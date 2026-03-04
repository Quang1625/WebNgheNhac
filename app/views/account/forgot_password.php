<div class="container py-5" style="max-width: 600px;">
    <div class="card shadow" style="border-radius: 1rem;">
        <div class="card-body p-5">
            <h2 class="text-center fw-bold mb-4">Quên mật khẩu</h2>
            <p class="text-center text-muted mb-4">Nhập tên đăng nhập hoặc email để đặt lại mật khẩu.</p>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="/webnghenhac/account/sendResetLink" method="post">
                <!-- Ô nhập Tên đăng nhập -->
                <div class="mb-3">
                    <label for="username" class="form-label">Tên đăng nhập:</label>
                    <input type="text" name="username" id="username" class="form-control" 
                           placeholder="Nhập tên đăng nhập" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required />
                </div>

                <!-- Ô nhập Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           placeholder="Nhập email của bạn" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required />
                </div>

                <div class="d-grid">
                    <button type="submit"  href="/webnghenhac/app/views/account/login.php" class="btn btn-warning btn-lg">Tiếp tục</button>
                </div>
            </form>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/account/forgot_password.css">
