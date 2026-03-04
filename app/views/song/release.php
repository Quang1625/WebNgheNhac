<?php include 'app/views/shares/header.php'; ?>

<div class="release-page py-5">
    <div class="container">
        <h2 class="release-page-title mb-4">Mới Phát Hành</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (!empty($newSongs)): ?>
            <div class="release-song-list">
                <?php foreach ($newSongs as $song): ?>
                    <a href="/webnghenhac/song/play/<?= $song['id'] ?>" class="release-song-item text-decoration-none">
                        <div class="d-flex align-items-center">
                            <img src="<?= !empty($song['image']) ? '/webnghenhac/' . htmlspecialchars($song['image']) : '/assets/default-song.png' ?>"
                                 width="60" height="60" class="release-song-thumb rounded me-3" alt="Ảnh bài hát">
                            <div class="release-song-info flex-grow-1">
                                <h5 class="release-song-name mb-1"><?= htmlspecialchars($song['nameSong']) ?></h5>
                                <p class="release-song-artist-album mb-1">
                                    <?= htmlspecialchars($song['artist_name'] ?? 'Chưa rõ') ?>
                                    <?= !empty($song['album_name']) ? ' • ' . htmlspecialchars($song['album_name']) : '' ?>
                                </p>
                                <small class="release-song-time text-secondary">
                                    Ngày phát hành: <?= htmlspecialchars($song['release_date'] ?? 'Không rõ') ?>
                                </small>
                            </div>
                            <?php if (SessionHelper::isAdmin()): ?>
                                <div class="release-actions ms-auto">
                                    <a href="/webnghenhac/song/edit/<?= $song['id'] ?>" class="btn btn-warning btn-sm me-2">
                                        <i class="fas fa-edit me-1"></i> Sửa
                                    </a>
                                    <a href="/webnghenhac/song/delete/<?= $song['id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa bài hát này?')">
                                        <i class="fas fa-trash-alt me-1"></i> Xóa
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-music me-2"></i> Không có bài hát mới phát hành nào.
            </div>
        <?php endif; ?>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/release.css">