<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Nghệ Sĩ | WebNgheNhac</title> 
    <link rel="icon" href="/webnghenhac/app/assets/uploads/image/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/webnghenhac/assets/uploads/css/artist/create.css">
    <style>
        /* Các style inline của bạn (nếu có) */
    </style>
</head>
<body>

<div class="artist-container">
    <div class="artist-card">
        <h2 class="artist-title">Thêm Nghệ Sĩ Mới</h2>

        <?php if (isset($error)): ?>
            <div class="artist-alert artist-alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form class="artist-form" action="../artist/create" method="POST" enctype="multipart/form-data">
            <div class="artist-form-group">
                <label class="artist-label" for="nameArtist">Tên Nghệ Sĩ</label>
                <input type="text" class="artist-input" id="nameArtist" name="nameArtist" required
                       placeholder="Nhập tên nghệ sĩ">
            </div>

            <div class="artist-form-group">
                <label class="artist-label" for="image">Ảnh Nghệ Sĩ</label>
                <div class="artist-file-upload">
                    <label for="image" class="artist-file-label">
                        <span class="artist-file-button">Chọn ảnh</span>
                        <span class="artist-file-name" id="fileName">Chưa có file được chọn</span>
                    </label>
                    <input type="file" class="artist-file-input" id="image" name="image" accept="image/*">
                </div>
            </div>

            <div class="artist-button-group">
                <button type="submit" class="artist-btn artist-btn-primary">
                    <i class="fas fa-plus-circle"></i> Thêm Nghệ Sĩ
                </button>
                <a href="/webNgheNhac/artist" class="artist-btn artist-btn-secondary">
                    <i class="fas fa-times"></i> Hủy
                </a>
            </div>
        </form>
    </div>
</div>


<script>
    // Hiển thị tên file khi chọn
    document.getElementById('image').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Chưa có file được chọn';
        document.getElementById('fileName').textContent = fileName;
    });

    // Thêm hiệu ứng khi focus vào input
    document.querySelectorAll('.artist-input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.artist-label').style.color = '#3b82f6';
        });

        input.addEventListener('blur', function() {
            this.parentElement.querySelector('.artist-label').style.color = '#94a3b8';
        });
    });
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/artist/create.css">
</body>
</html>