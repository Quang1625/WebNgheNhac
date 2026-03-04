<?php include 'app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-4 fw-bold text-light">Chi tiết Nghệ Sĩ</h1>
    </div>

    <?php if ($artist): ?>
        <div class="card mb-4" style="background-color: #001642; color: white;">
            <div class="card-body">
                <h2 class="card-title"><?php echo htmlspecialchars($artist['nameArtist']); ?></h2>
                <div class="mb-3">
                    <?php if (!empty($artist['image'])): ?>
                        <img src="/webnghenhac/public/uploads/artist/<?= htmlspecialchars($artist['image']) ?>" 
                             alt="<?php echo htmlspecialchars($artist['nameArtist']); ?>" 
                             class="img-fluid" 
                             style="max-width: 200px; border-radius: 1rem; float: left; margin-right: 15px;">
                    <?php else: ?>
                        <span class="text-white">Không có ảnh</span>
                    <?php endif; ?>
                </div>
                <p class="card-text">
                    <?php 
                    echo isset($artist['description']) ? nl2br(htmlspecialchars($artist['description'])) : 'Không có mô tả';
                    ?>
                </p>
                <div class="mt-3">
                    <a href="/webnghenhac/artist/edit/<?php echo $artist['id']; ?>" class="btn btn-warning me-2">Sửa</a>
                    <a href="/webnghenhac/artist" class="btn btn-secondary">Quay lại</a>
                </div>
            </div>
        </div>

        <!-- Danh sách bài hát của nghệ sĩ -->
        <div class="artist-songs-section">
            <h3 class="text-light">Các bài hát của nghệ sĩ</h3>
            <?php if (!empty($artistSongs)): ?>
                <ul class="list-group">
                    <?php foreach ($artistSongs as $song): ?>
                        <li class="list-group-item">
                            <a href="/webnghenhac/song/play/<?php echo $song['id']; ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($song['nameSong']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    Nghệ sĩ chưa có bài hát nào.
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="alert alert-danger" role="alert">
            Nghệ sĩ không tồn tại.
        </div>
    <?php endif; ?>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/artist/show.css">