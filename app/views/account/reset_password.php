<div class="container py-5" style="max-width: 600px;">
    <div class="card shadow" style="border-radius: 1rem;">
        <div class="card-body p-5">
        <h2 style="text-align: center; font-weight: bold; margin-bottom: 1.5rem; font-size: 2.5em;">Đặt lại mật khẩu</h2>
            <p class="text-center text-muted mb-4">Nhập mật khẩu mới của bạn.</p>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="/webnghenhac/account/update_password" method="post">
                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu mới:</label>
                    <input type="password" name="password" id="password" class="form-control" 
                           placeholder="Nhập mật khẩu mới" required />
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Xác nhận mật khẩu:</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" 
                           placeholder="Xác nhận mật khẩu" required />
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-warning btn-lg">Đổi mật khẩu</button>
                </div>
            </form>
        </div>
    </div>
</div>
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/account/reset_password.css">
