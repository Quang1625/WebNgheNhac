<?php include 'app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="mb-3">
    <?php if (SessionHelper::isAdmin()): ?>
        <a href="/webnghenhac/song/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Thêm Bài Hát
        </a>
        <br></br>
        <?php endif; ?>
        <h1 class="custom-title fw-bold text-primary mb-0">Gợi Ý Cho Bạn</h1>
        <div class="d-flex mt-1 align-items-center">
    <div class="d-flex" style="gap: 0.1rem;">
        <button class="btn btn-sm btn-primary rounded-pill px-2 py-1 text-white genre-button" data-genre="all">TẤT CẢ</button>
        <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 text-white genre-button" data-genre="pop">POP</button>
        <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 text-white genre-button" data-genre="rock">ROCK</button>
        <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 text-white genre-button" data-genre="ballad">BALLAD</button>
        <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 text-white genre-button" data-genre="EDM">EDM</button>
        <?php if (count($songs) > 4): ?>
            <div class="ms-2">
                <a href="/webnghenhac/song/all" class="btn btn-link text-primary xem-them-link" style="text-decoration: none; font-size: 0.9rem;">Xem thêm
                    <img src="/webnghenhac/app/assets/uploads/image/arrow.png" alt="Xem thêm"
                         style="width: 16px; height: 16px; vertical-align: middle; margin-left: 3px;">
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-start" id="song-list">
        <?php if (empty($songs)): ?>
            <div class="col-12 text-center text-white">
                <i class="fas fa-music fa-2x mb-2"></i>
                <p>Không có bài hát nào</p>
            </div>
        <?php else: ?>
            <?php
            $displaySongs = array_slice($songs, 0, 4);
           foreach ($displaySongs as $song): ?>
    <div class="col-auto song-item" data-song-genre="<?= htmlspecialchars(strtolower($song->category_name ?? '')) ?>">
                    <a href="/webnghenhac/song/play/<?= $song->id ?>" class="text-decoration-none song-card-link">
                        <div class="card h-100 shadow-sm rounded-4 text-white song-card" style="background-color: #0c1a38;">
                            <img src="<?= $song->image ? htmlspecialchars($song->image) : '/webnghenhac/assets/uploads/image/default.jpg' ?>"
                                 class="card-img-top rounded-top-4"
                                 alt="Ảnh bài hát">
                            <div class="card-body d-flex flex-column justify-content-between py-2">
                                <div>
                                    <h6 class="card-title mb-0"><?= htmlspecialchars($song->nameSong) ?></h6>
                                    <p class="card-text text-white mb-0" style="font-size: 0.75rem;">
                                        <?= htmlspecialchars($song->artist_name) ?>
                                    </p>
                                </div>
                                <div class="d-flex justify-content-between mt-auto pt-1">
                                    <?php if (SessionHelper::isAdmin()): ?>
                                        <div class="btn-group" role="group">
                                            <a href="/webnghenhac/song/edit/<?= $song->id ?>"
                                               class="btn btn-sm btn-outline-warning px-2 py-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                        <div class="btn-group" role="group">
                                            <a href="/webnghenhac/song/delete/<?= $song->id ?>"
                                               class="btn btn-sm btn-outline-danger px-2 py-1"
                                               onclick="if(confirm('Bạn có chắc chắn muốn xóa bài hát này?')) window.location.href=this.href;">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center">
    <h2 class="custom-title fw-bold text-primary mt-4 mb-0">Mới Phát Hành</h2>
    <?php if (count($songs) > 4): ?>
        <div>
            <a href="/webnghenhac/song/release" class="btn btn-link text-primary" style="text-decoration: none;">
                Xem thêm <img src="/webnghenhac/app/assets/uploads/image/arrow.png" alt="Xem thêm" style="width: 20px; height: 20px; vertical-align: middle; margin-left: 5px;">
            </a>
        </div>
    <?php endif; ?>
</div>
<div class="d-flex flex-wrap justify-content-start">
    <?php if (empty($topSongs)): ?>
        <div class="col-12 text-center text-white">
            <i class="fas fa-music fa-2x mb-2"></i>
            <p>Không có bài hát mới phát hành gần đây</p>
        </div>
    <?php else: ?>
        <?php foreach ($topSongs as $recentSong): ?>
            <div class="col-auto song-item">
                <a href="/webnghenhac/song/play/<?= $recentSong->id ?>" class="text-decoration-none song-card-link">
                    <div class="card h-100 shadow-sm rounded-4 text-white song-card" style="background-color: #152d54;">
                        <img src="<?= $recentSong->image ? htmlspecialchars($recentSong->image) : 'app/assets/uploads/image/default.jpg' ?>"
                             class="card-img-top rounded-top-4"
                             alt="Ảnh bài hát">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($recentSong->nameSong) ?></h5>
                                <p class="card-text text-white mb-2" style="font-size: 0.85rem;">
                                    <?= htmlspecialchars($recentSong->artist_name) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="d-flex justify-content-between align-items-center">
    <h2 class="custom-title fw-bold text-primary mt-4 mb-0">Thịnh hành</h2>
    <?php if (!empty($trendingSongs) && count($trendingSongs) > 4): ?>
        <div>
            <a href="/webnghenhac/song/trending" class="btn btn-link text-primary" style="text-decoration: none;">
                Xem thêm <img src="/webnghenhac/app/assets/uploads/image/arrow.png" alt="Xem thêm" style="width: 20px; height: 20px; vertical-align: middle; margin-left: 5px;">
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="d-flex flex-wrap justify-content-start">
    <?php if (empty($trendingSongs)): ?>
        <div class="col-12 text-center text-white">
            <i class="fas fa-music fa-2x mb-2"></i>
            <p>Hiện không có bài hát thịnh hành</p>
        </div>
    <?php else: ?>
        <?php foreach ($trendingSongs as $trendingSong): ?>
            <div class="col-auto song-item">
                <a href="/webnghenhac/song/play/<?= $trendingSong->id ?>" class="text-decoration-none song-card-link">
                    <div class="card h-100 shadow-sm rounded-4 text-white song-card" style="background-color: #1a3a6a;">
                        <img src="<?= !empty($trendingSong->image) ? htmlspecialchars($trendingSong->image) : '/webnghenhac/app/assets/uploads/image/default.jpg' ?>"
                             class="card-img-top rounded-top-4"
                             alt="Ảnh bài hát">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($trendingSong->nameSong) ?></h5>
                                <p class="card-text text-white mb-2" style="font-size: 0.85rem;">
                                    <?= htmlspecialchars($trendingSong->artist_name ?? 'Nghệ sĩ chưa xác định') ?>
                                </p>
                                <small class="text-white-50">
                                    <i class="fas fa-headphones me-1"></i>
                                    <?= htmlspecialchars($trendingSong->play_count ?? 0) ?> lượt nghe
                                </small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/list.css">
<script>
document.addEventListener('DOMContentLoaded', function() {
    const genreButtons = document.querySelectorAll('.genre-button');
    const songItems = document.querySelectorAll('#song-list .song-item');
    const songListContainer = document.getElementById('song-list');
    let noSongsMessage = null;

    genreButtons.forEach(button => {
        button.addEventListener('click', function() {
            const selectedGenre = this.getAttribute('data-genre');

            // Reset trạng thái active của các nút
            genreButtons.forEach(btn => {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary');

            let foundSongs = false;

            songItems.forEach(item => {
                const songGenre = item.getAttribute('data-song-genre');
                if (selectedGenre === 'all' || songGenre === selectedGenre) {
                    item.style.display = 'block';
                    foundSongs = true;
                } else {
                    item.style.display = 'none';
                }
            });

            // Hiển thị hoặc ẩn thông báo không có bài hát
            if (!foundSongs) {
                if (!noSongsMessage) {
                    noSongsMessage = document.createElement('div');
                    noSongsMessage.id = 'no-songs-message';
                    noSongsMessage.className = 'col-12 text-center text-white mt-4';
                    noSongsMessage.innerHTML = `
                        <i class="fas fa-music fa-2x mb-2"></i>
                        <p>Không có bài hát nào thuộc thể loại này</p>`;
                    songListContainer.appendChild(noSongsMessage);
                } else {
                    noSongsMessage.style.display = 'block';
                }
            } else if (noSongsMessage) {
                noSongsMessage.style.display = 'none';
            }
        });
    });

    // Kích hoạt nút "TẤT CẢ" khi load trang
    const allButton = document.querySelector('.genre-button[data-genre="all"]');
    if (allButton) {
        allButton.click();
    }
});
</script>
