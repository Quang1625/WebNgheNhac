<?php include 'app/views/shares/header.php'; ?>

<div class="favorites-container py-5">
    <div class="container">
        <h2 class="favorites-title mb-4">
            <i class="fas fa-heart text-danger me-2"></i> Bài hát yêu thích
        </h2>

        <?php if (!empty($favoriteSongs)): ?>
            <div class="favorites-grid">
                <?php foreach ($favoriteSongs as $song): ?>
                    <div class="song-item">
                        <a href="/webnghenhac/song/play/<?= $song['id'] ?>" class="song-card-link">
                            <div class="song-card">
                                <img src="<?= htmlspecialchars($song['image'] ?? '/assets/default-cover.jpg') ?>"
                                     class="card-img-top"
                                     alt="<?= htmlspecialchars($song['nameSong'] . ' - ' . $song['artist_name']) ?>">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-1"><?= htmlspecialchars($song['nameSong']) ?></h5>
                                        <p class="card-text mb-2"><?= htmlspecialchars($song['artist_name']) ?></p>
                                    </div>
                                  
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-favorites text-center py-5">
                <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>
                <h4 class="text-white">Chưa có bài hát yêu thích</h4>
                <a href="/webnghenhac/song" class="btn btn-primary mt-3">
                    <i class="fas fa-music me-2"></i> Khám phá ngay
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="toast" class="toast"></div>



<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/favorite/favorites.css">
