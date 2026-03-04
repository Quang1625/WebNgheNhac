<div class="container py-4">
    <div class="card">
        <h2 class="text-primary">Chỉnh sửa bài hát</h2>
        <div class="divider"></div>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="form-grid">
                <div class="form-group">
                    <label for="nameSong" class="form-label">Tên bài hát</label>
                    <input type="text" class="form-control" id="nameSong" name="nameSong" value="<?= htmlspecialchars($song['nameSong']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($song['description']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image" class="form-label">Hình ảnh bìa</label>
                    <div class="file-upload-box">
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <label class="file-upload-label" for="image">Chọn tệp</label>
                    </div>
                    <?php if (!empty($song['image'])): ?>
                        <p class="mt-2">Hình ảnh hiện tại:</p>
                        <img src="app/assets/uploads/image/default.jpg<?= htmlspecialchars($song['image']) ?>" alt="Cover" class="img-thumbnail">
                    <?php endif; ?>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    <a href="/webnghenhac/song" class="btn btn-secondary">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/edit.css">