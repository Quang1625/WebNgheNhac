<?php include 'app/views/shares/header.php'; ?>
<div class="container">
    <h1>Thông Tin Người Dùng</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($profile)): ?>
        <form method="post" action="/profile/update">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="form-group">
                <label for="username">Tên đăng nhập:</label>
                <input type="text" class="form-control" name="username" id="username" 
                       value="<?= htmlspecialchars($profile['username']) ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="fullname">Họ và tên:</label>
                <input type="text" class="form-control" name="fullname" id="fullname" 
                       value="<?= htmlspecialchars($profile['fullname']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" name="email" id="email" 
                       value="<?= htmlspecialchars($profile['email']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="created_at">Ngày đăng ký:</label>
                <input type="text" class="form-control" name="created_at" id="created_at" 
                       value="<?= htmlspecialchars(date('d-m-Y H:i:s', strtotime($profile['created_at']))) ?>" readonly>
            </div>
            <div class="form-group">
                <label for="updated_at">Ngày cập nhật:</label>
                <input type="text" class="form-control" name="updated_at" id="updated_at" 
                       value="<?= htmlspecialchars(date('d-m-Y H:i:s', strtotime($profile['updated_at']))) ?>" readonly>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
        </form>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php elseif (isset($message)): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php elseif (empty($profile) && !isset($error) && !isset($message)): ?>
        <div class="alert alert-warning">
            Không tìm thấy thông tin người dùng. Vui lòng đăng nhập lại.
        
        </div>
    <?php endif; ?>             
</div>
