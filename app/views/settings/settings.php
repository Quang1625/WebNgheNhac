<?php include 'app/views/shares/header.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài Đặt Tài Khoản</title>
    <style>
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cài Đặt Tài Khoản</h1>
        
        <?php if (isset($errorMessage)): ?>
            <div class="error"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (isset($user)): ?>
            <form action="/webnghenhac/update_account.php" method="post">
                <label for="name">Tên:</label>
                <input type="text" name="name" id="name" value="<?= htmlspecialchars($user->name) ?>" required>
                <br>
                
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($user->email) ?>" required>
                <br>
                
                <label for="password">Mật Khẩu Mới:</label>
                <input type="password" name="password" id="password">
                <small>(Để trống nếu không thay đổi)</small>
                <br>
                
                <button type="submit">Cập Nhật</button>
            </form>
        <?php else: ?>
            <p>Thông tin tài khoản không tìm thấy.</p>
        <?php endif; ?>
    </div>
</body>
</html>