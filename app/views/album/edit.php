<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/album/edit.css">

<div class="card">
    <h2>Chỉnh sửa Album</h2>
    <div class="divider"></div> <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger animate__animated animate__fadeIn"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form class="form-grid" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nameAlbum" class="form-label">Tên Album</label>
            <input type="text" id="nameAlbum" name="nameAlbum" class="form-control"
                   value="<?php echo htmlspecialchars($album['nameAlbum'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="artist_id" class="form-label">Nghệ sĩ</label>
            <select id="artist_id" name="artist_id" class="form-control artist-select" required>
                <option value="">Chọn nghệ sĩ</option>
                <?php foreach ($artists as $artist): ?>
                    <option value="<?php echo htmlspecialchars($artist['id']); ?>"
                        <?php if (isset($album['artist_id']) && $artist['id'] == $album['artist_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($artist['nameArtist']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group full-width">
            <label for="description" class="form-label">Mô tả</label>
            <textarea id="description" name="description" class="form-control" rows="4"><?php
                echo htmlspecialchars($album['description'] ?? '');
            ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Ảnh bìa hiện tại</label>
            <div class="current-image">
                <?php if (!empty($album['image'])): ?>
                    <img src="/webnghenhac/app/assets/uploads/image/<?php echo htmlspecialchars($album['image']); ?>"
                         alt="Ảnh bìa hiện tại của <?php echo htmlspecialchars($album['nameAlbum'] ?? 'Album'); ?>">
                    <p class="text-muted">Ảnh bìa đang được sử dụng.</p>
                <?php else: ?>
                    <img src="/webnghenhac/assets/uploads/covers/default-song-cover.jpg"
                         alt="Không có ảnh bìa">
                    <p class="text-muted">Album này chưa có ảnh bìa.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="new_image" class="form-label">Tải ảnh bìa mới</label>
            <input type="file" id="new_image" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Để trống nếu bạn muốn giữ ảnh bìa hiện tại.</small>
        </div>

        <div class="button-group">
            <button type="submit" class="btn btn-primary">Cập nhật Album</button>
            <a href="/webnghenhac/album" class="btn btn-secondary">Hủy bỏ</a>
        </div>
    </form>
</div>