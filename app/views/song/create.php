<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Bài Hát Mới | Web Nghe Nhạc</title> <link rel="icon" href="/webnghenhac/public/favicon.png" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/webnghenhac/app/assets/uploads/css/style.css">
    <link rel="stylesheet" href="/webnghenhac/assets/uploads/css/shares/header.css">
    <link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/create.css">
</head>

<div class="card">
    <h2>Thêm bài hát mới</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST" action="/webnghenhac/song/save" enctype="multipart/form-data" onsubmit="return validateForm();" class="form-grid">
        <div class="form-group">
            <label class="form-label">Tên bài hát</label>
            <input type="text" name="nameSong" class="form-control" placeholder="Nhập tên bài hát" required>
        </div>

        <div class="form-group">
            <label class="form-label">Nghệ Sỹ</label>
            <select name="artist" class="form-control" required>
                <option value="">Chọn Nghệ Sỹ</option>
                <?php foreach ($artists as $artist): ?>
                    <option value="<?php echo $artist['id']; ?>"><?php echo htmlspecialchars($artist['nameArtist']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Album</label>
            <select name="album" class="form-control">
                <option value="">Chọn album (không bắt buộc)</option>
                <?php foreach ($albums as $album): ?>
                    <option value="<?php echo $album['id']; ?>"><?php echo htmlspecialchars($album['nameAlbum']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Thể loại</label>
            <select name="category" class="form-control" required>
                <option value="">Chọn thể loại</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['NAME']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Background nhạc</label>
            <select name="background" class="form-control">
                <option value="">Chọn background</option>
                <?php foreach ($backgrounds as $bg): ?>
                    <option value="<?php echo $bg['id']; ?>"><?php echo htmlspecialchars($bg['nameMusic_bg']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group full-width">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Nhập mô tả bài hát"></textarea>
        </div>

        <div class="form-group full-width">
            <label class="form-label">File âm thanh</label>
            <input type="file" name="audio_file" class="form-control" accept="audio/*" required>
        </div>

        <div class="form-group full-width">
            <label class="form-label">Ảnh bìa</label>
            <input type="file" name="cover_image" class="form-control" accept="image/*">
        </div>

        <div class="form-group full-width">
            <label class="form-label">Ngày phát hành</label>
            <input type="date" name="release_date" class="form-control" required>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-submit">Thêm bài hát</button>
            <a href="/webnghenhac/song" class="btn-cancel">Hủy bỏ</a>
        </div>
    </form>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/create.css">