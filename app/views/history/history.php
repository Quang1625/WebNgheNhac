<?php include 'app/views/shares/header.php'; ?>

<div class="history-container py-5">
    <div class="container">
        <h2 class="history-title mb-4">Nghe gần đây</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if (!empty($history)): ?>
            <div class="history-list">
                <?php foreach ($history as $item): ?>
                    <a href="/webnghenhac/song/play/<?= $item->song_id ?>" class="history-item text-decoration-none">
                        <div class="d-flex align-items-center">
                            <img src="<?= !empty($item->image) ? $item->image : '/assets/default-song.png' ?>"
                                 width="60" height="60" class="history-thumb rounded me-3" alt="Ảnh bài hát">
                            <div class="history-info flex-grow-1">
                                <h5 class="history-song-name mb-1"><?= htmlspecialchars($item->nameSong) ?></h5>
                                <p class="history-artist-album mb-1">
                                    <?= htmlspecialchars($item->nameArtist) ?>
                                    <?= !empty($item->album_name) ? ' • ' . htmlspecialchars($item->album_name) : '' ?>
                                </p>
                                <small class="history-time text-secondary"><?= date('d/m/Y H:i', strtotime($item->listened_at)) ?></small>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="clear-history-button mt-4">
                <form action="/webnghenhac/history/clear" method="post">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-2"></i> Xóa toàn bộ lịch sử
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-history me-2"></i> Bạn chưa có lịch sử nghe nhạc
            </div>
        <?php endif; ?>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/history/history.css">
