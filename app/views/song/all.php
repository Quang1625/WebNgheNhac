<?php include 'app/views/shares/header.php'; ?>

<div class="all-container py-5">
    <div class="container">
        <h2 class="all-title mb-4">Dành Cho Bạn</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (!empty($songs)): ?>
            <div class="all-list">
                <?php foreach ($songs as $song): ?>
                    <a href="/webnghenhac/song/play/<?= $song->id ?>" class="all-item text-decoration-none">
                        <div class="d-flex align-items-center">
                            <img src="<?= !empty($song->image) ? '/webnghenhac/' . htmlspecialchars($song->image) : '/assets/default-song.png' ?>"
                                 width="60" height="60" class="all-thumb rounded me-3" alt="Ảnh bài hát">
                            <div class="all-info flex-grow-1">
                                <h5 class="all-song-name mb-1"><?= htmlspecialchars($song->nameSong) ?></h5>
                                <p class="all-artist-album mb-1">
                                    <?= htmlspecialchars($song->artist_name ?? 'Chưa rõ') ?>
                                    <?= !empty($song->album_name) ? ' • ' . htmlspecialchars($song->album_name) : '' ?>
                                </p>
                                <small class="al-time text-white">
                                    Ngày phát hành: <?= htmlspecialchars($song->release_date ?? 'Không rõ') ?>
                                </small>
                            </div>
                            <?php if (SessionHelper::isAdmin()): ?>
                                <div class="actions-all ms-auto">
                                    <a href="/webnghenhac/song/edit/<?= $song->id ?>" class="btn btn-warning btn-sm me-2">
                                        <i class="fas fa-edit me-1"></i> Sửa
                                    </a>
                                    <a href="/webnghenhac/song/delete/<?= $song->id ?>" class="btn btn-danger btn-sm"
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
                <i class="fas fa-music me-2"></i> Không có bài hát nào.
            </div>
        <?php endif; ?>
    </div>
</div>



<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/all.css">