<?php include 'app/views/shares/header.php'; ?>
<link rel="stylesheet" href="/webnghenhac/assets/css/song/trending.css">
<div class="trending-container py-5">
    <div class="container">
        <h2 class="trending-title mb-4">Bài Hát Thịnh Hành</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (!empty($trendingSongs)): ?>
            <div class="trending-list">
                <?php foreach ($trendingSongs as $index => $song): ?>
                    <div class="trending-item">
                        <div class="d-flex align-items-center">
                            <!-- Số thứ tự -->
                            <div class="trending-rank me-3">
                                <?= $index + 1 ?>
                            </div>
                            
                            <!-- Ảnh bài hát -->
                            <img src="<?= !empty($song->image) ? '/webnghenhac/' . htmlspecialchars($song->image) : '/webnghenhac/assets/uploads/image/default.jpg' ?>"
                                 width="80" height="80" class="trending-thumb rounded me-3" alt="Ảnh bài hát">
                                 
                            <!-- Thông tin bài hát -->
                            <div class="trending-info flex-grow-1">
                                <h5 class="trending-song-name mb-1">
                                    <a href="/webnghenhac/song/play/<?= htmlspecialchars($song->id) ?>" class="text-decoration-none text-white">
                                        <?= htmlspecialchars($song->nameSong) ?>
                                    </a>
                                </h5>
                                <p class="trending-artist-album mb-1">
                                    <?= htmlspecialchars($song->artist_name ?? 'Nghệ sĩ chưa xác định') ?>
                                    <?= !empty($song->album_name) ? ' • ' . htmlspecialchars($song->album_name) : '' ?>
                                </p>
                                <small class="trending-play-count text-white">
                                    <i class="fas fa-headphones-alt me-1"></i> 
                                    <?= htmlspecialchars($song->play_count ?? 0) ?> lượt nghe
                                </small>
                            </div>
                            
                            <!-- Nút thêm vào thư viện -->
                            <?php if (SessionHelper::isLoggedIn()): ?>
                                <button class="btn btn-outline-success btn-sm ms-2 add-to-library-btn"
                                        data-song-id="<?= htmlspecialchars($song->id) ?>">
                                    <i class="fas fa-plus"></i> Thêm
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-fire me-2"></i> Hiện tại không có bài hát nào thịnh hành.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addToLibraryButtons = document.querySelectorAll('.add-to-library-btn');
        
        addToLibraryButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Ngăn chặn hành vi mặc định
                e.stopPropagation(); // Ngăn chặn sự kiện lan truyền
                
                const songId = this.dataset.songId;
                fetch('/webnghenhac/song/addToLibrary/' + songId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Thay đổi giao diện nút khi thêm thành công
                        this.innerHTML = '<i class="fas fa-check"></i> Đã thêm';
                        this.classList.remove('btn-outline-success');
                        this.classList.add('btn-success', 'disabled');
                        
                        // Hiển thị thông báo
                        alert(data.message);
                    } else {
                        alert(data.message || 'Có lỗi xảy ra');
                    }
                })
                .catch(error => {
                    console.error('Lỗi:', error);
                    alert('Đã xảy ra lỗi khi thêm vào thư viện.');
                });
            });
        });
    });
</script>