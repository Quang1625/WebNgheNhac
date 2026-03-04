<?php include $_SERVER['DOCUMENT_ROOT'] . '/webnghenhac/app/views/shares/header.php'; ?>
<!-- Include Plyr.js CSS & JS -->
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/play.css">

<!-- Thêm nhạc nền -->
<audio id="background-music" autoplay loop>
    <source src="/path/to/your/music.mp3" type="audio/mpeg">
    Trình duyệt của bạn không hỗ trợ phát nhạc.
</audio>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const audio = document.getElementById('background-music');
    const isPlaying = localStorage.getItem('isPlaying');

    if (isPlaying === 'true') {
        audio.play();
    } else {
        audio.pause();
    }

    audio.addEventListener('play', function() {
        localStorage.setItem('isPlaying', 'true');
    });

    audio.addEventListener('pause', function() {
        localStorage.setItem('isPlaying', 'false');
    });
});
</script>

<div class="music-player-container">
    <div class="player-grid">
        <!-- Main Player Section -->
        <div class="player-main">
            <div class="song-cover-art animate__animated animate__fadeIn">
                <img src="<?= $song['image'] ? '/webnghenhac/' . htmlspecialchars($song['image']) : '/webnghenhac/assets/uploads/covers/default-song-cover.jpg' ?>"
                     alt="<?= htmlspecialchars($song['nameSong']) ?>"
                     class="rounded song-thumb cover-image me-3"
                     width="350"
                     height="350">
                <div class="play-overlay" id="playOverlayBtn">
                    <img id="playPauseIcon" src="/webnghenhac/app/assets/uploads/image/play1.png" alt="Play" class="overlay-icon">
                </div>
            </div>

            <div class="song-info animate__animated animate__fadeInUp">
                <h1 class="song-title text-white"><?= htmlspecialchars($song['nameSong']) ?></h1>
                <p class="song-artist">
                    <i class="fas fa-microphone-alt"></i> <?= htmlspecialchars($song['artist_name'] ?? 'Ca sĩ chưa cập nhật') ?>
                </p>
               
                <!-- Audio Player -->
                <div class="audio-player-wrapper">
                    <audio id="player" controls>
                        <source src="/webnghenhac/song/stream/<?= $song['id'] ?>" type="audio/mp3">
                        Trình duyệt của bạn không hỗ trợ phát nhạc.
                    </audio>
                </div>

                <!-- Song Controls -->
                <div class="song-controls">
                    <button id="likeBtn" class="control-btn like-btn">
                        <img id="likeIcon" src="/webnghenhac/app/assets/uploads/image/like_empty.png" alt="Yêu thích" class="like-icon">
                        <span id="likeCount"><?= $this->songModel->getLikeCount($song['id']) ?></span>
                    </button>
                    <button id="repeatBtn" class="control-btn repeat-btn" title="Bật/tắt lặp lại">
                        <img src="/webnghenhac/app/assets/uploads/image/repeat.png" alt="Lặp lại" class="like-icon">
                    </button>
                    <button id="rewindBtn" class="control-btn rewind-btn" title="Lùi lại">
                        <img src="/webnghenhac/app/assets/uploads/image/rewind.png" alt="Lùi lại" class="like-icon">
                    </button>
                    <button id="nextBtn" class="control-btn next-btn" title="Tiếp theo">
                        <img src="/webnghenhac/app/assets/uploads/image/forward.png" alt="Tiếp theo" class="like-icon">
                    </button>
                    <button class="control-btn next-btn" data-bs-toggle="collapse" data-bs-target="#commentSection" title="Bình luận">
                        <img src="/webnghenhac/app/assets/uploads/image/comment.png" alt="Bình luận" class="like-icon">
                    </button>

                    <div class="dropdown d-inline-block">
                    <button class="control-btn" type="button" id="moreOptions" data-bs-toggle="dropdown" aria-expanded="false" title="Xem thêm">
                        <img src="/webnghenhac/app/assets/uploads/image/more.png" alt="Xem thêm" class="like-icon">
                    </button>

                    <ul class="dropdown-menu dropdown-menu-dark shadow" aria-labelledby="moreOptions">
                        <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" id="addToLibraryBtn">
                            <img src="/webnghenhac/app/assets/uploads/image/add.png" alt="Thêm vào thư viện" class="me-2" style="width: 18px;"> Thêm vào thư viện
                        </a>
                        </li>
                        <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" id="showLyricsBtn">
                            <img src="/webnghenhac/app/assets/uploads/image/lyrics.png" alt="Lời bài hát" class="me-2" style="width: 18px;"> Lời bài hát
                        </a>
                        </li>
                        <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" id="shareBtn">
                            <img src="/webnghenhac/app/assets/uploads/image/share.png" alt="Chia sẻ" class="me-2" style="width: 18px;"> Chia sẻ
                        </a>
                        </li>
                         <li>
                            <hr class="dropdown-divider"> </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#" id="addToPlaylistBtn">
                                <img src="/webnghenhac/app/assets/uploads/image/playlist.png" alt="Thêm vào playlist" class="me-2" style="width: 18px;"> Thêm vào Playlist
                            </a>
                        </li>
                    </ul>
                    </div>
                </div>

            

                <div class="song-details">
                    <div class="detail-card">
                        <h3><i class="fas fa-info-circle"></i> Thông tin bài hát</h3>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <span class="detail-label text-white">Thể loại</span>
                                <span class="detail-value text-white"><?= htmlspecialchars($song['category_name'] ?? 'Chưa xác định') ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label text-white">Nền âm nhạc</span>
                                <span class="detail-value text-white"><?= htmlspecialchars($song['background_name'] ?? 'Chưa xác định') ?></span>
                            </div>
                            <?php if (!empty($song['album_name'])): ?>
                            <div class="detail-item">
                                <span class="detail-label text-white">Album</span>
                                <span class="detail-value text-white"><?= htmlspecialchars($song['album_name']) ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="detail-item">
                                <span class="detail-label text-white">Ngày phát hành</span>
                                <span class="detail-value text-white">
                                    <?php
                                    if (!empty($song['release_date'])) {
                                        $releaseDate = new DateTime($song['release_date']);
                                        echo htmlspecialchars($releaseDate->format('d/m/Y'));
                                    } else {
                                        echo 'Chưa xác định';
                                    }
                                    ?>
                                </span>
                            </div>
                             <?php if (!empty($song['artist_name'])): ?>
                            <div class="detail-item">
                                <span class="detail-label text-white">Nghệ sĩ</span>
                                <span class="detail-value text-white">
                                    <a href="/webnghenhac/artist/show/<?= htmlspecialchars($song['artist_id']) ?>"
                                       class="text-decoration-none text-light">
                                        <?= htmlspecialchars($song['artist_name']) ?>
                                    </a>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if (!empty($song['description'])): ?>
                <div class="song-description">
                    <h4><i class="fas fa-align-left text-white"></i> Giới thiệu</h4>
                    <p><?= nl2br(htmlspecialchars($song['description'] ?? '')) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="related-songs-section">
            <div class="section-header">
                <h3><i class="fas fa-music"></i> Bài hát liên quan</h3>
            </div>
            <div class="related-list">
                <?php if (!empty($relatedSongs)): ?>
                    <?php foreach ($relatedSongs as $relatedSong): ?>
                        <?php if ($relatedSong['id'] != $song['id']): ?>
                            <a href="/webnghenhac/song/play/<?= $relatedSong['id'] ?>" class="related-song">
                                <div class="related-song-cover">
                                    <img src="<?= !empty($relatedSong['image']) ? '/webnghenhac/' . htmlspecialchars($relatedSong['image']) : '/webnghenhac/assets/uploads/covers/default-song-cover.jpg' ?>" 
                                         alt="<?= htmlspecialchars($relatedSong['nameSong']) ?>">
                                </div>
                                <div class="related-song-info">
                                    <h4 class="text-white"><?= htmlspecialchars($relatedSong['nameSong']) ?></h4>
                                    <p class="text-white"><?= htmlspecialchars($relatedSong['artist_name'] ?? '') ?></p>
                                </div>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-related">
                        <i class="fas fa-info-circle"></i> Không có bài hát liên quan
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar Section -->
            <div class="player-sidebar">
                <!-- Comments Section -->
                <div class="sidebar-section comments-section">
                    <div class="section-header">
                        <h3><i class="fas fa-comments"></i> Bình luận</h3>
                        <button id="toggleComments" class="toggle-btn">
                            <i class="fas fa-chevron-up"></i>
                        </button>
                    </div>

                    <div id="commentSection" class="collapse show">
                        <?php if (isset($_SESSION['account_id'])): ?>
                            <form id="commentForm" class="comment-form">
                                <input type="hidden" name="song_id" value="<?= $song['id'] ?>">
                                <input type="hidden" name="_csrf" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                <div class="form-group">
                                    <textarea class="form-control" name="content" rows="2" placeholder="Viết bình luận của bạn..." required></textarea>
                                </div>
                                <button type="submit" class="btn-submit-comment">
                                    <i class="fas fa-paper-plane"></i> Gửi
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="login-prompt">
                                <i class="fas fa-info-circle"></i> Vui lòng <a href="/webnghenhac/account/login">đăng nhập</a> để bình luận
                            </div>
                        <?php endif; ?>

                        <div id="commentsList" class="comments-list show-comments">
    <?php if (!empty($comments) && is_array($comments)): ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment-card" id="comment-<?= $comment['id'] ?>">
                <div class="comment-avatar">
                    <?= strtoupper(substr($comment['username'], 0, 1)) ?>
                </div>
                <div class="comment-body">
                    <div class="comment-header">
                        <span class="comment-author text-white"><?= htmlspecialchars($comment['username']) ?></span>
                        <span class="comment-time text-white"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                        <?php if (isset($_SESSION['account_id']) && $_SESSION['account_id'] == $comment['account_id']): ?>
                            <button class="btn-delete-comment" data-comment-id="<?= $comment['id'] ?>">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="comment-content text-white">
                        <?= nl2br(htmlspecialchars($comment['content'])) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-comments">
            <i class="far fa-comment-dots"></i> Chưa có bình luận nào
        </div>
    <?php endif; ?>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Phần hiển thị lyrics -->
<div class="lyrics-container mt-4">
    <div class="card" style="background-color: #001642; color: white;">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">
                <i class="fas fa-music me-2"></i>Lời bài hát
                <?php if (SessionHelper::isAdmin()): ?>
                    <a href="/webnghenhac/song/addLyrics/<?= $song['id'] ?>" class="btn btn-sm btn-outline-light float-end">
                        <i class="fas fa-edit"></i> Chỉnh sửa
                    </a>
                <?php endif; ?>
            </h3>
        </div>
        <div class="card-body">
            <div id="lyrics-display" class="lyrics-display">
                <?php if (!empty($lyrics) && is_array($lyrics)): ?>
                    <?php foreach ($lyrics as $lyric): ?>
                        <div class="lyric-line mb-3 p-2 border-bottom" 
                             data-time="<?= round($lyric['timecode']) ?>"
                             onclick="seekToTime(<?= round($lyric['timecode']) ?>)"
                             style="cursor: pointer;">
                            <div class="lyric-time small text-white mb-1">
                                <?php
                                $totalSeconds = (float)$lyric['timecode'];
                                $minutes = floor($totalSeconds / 60);
                                $seconds = floor(fmod($totalSeconds, 60));
                                $milliseconds = round(($totalSeconds - floor($totalSeconds)) * 100);
                                
                                echo sprintf("%02d:%02d.%02d", $minutes, $seconds, $milliseconds);
                                ?>
                            </div>
                            <div class="lyric-text">
                                <?= nl2br(htmlspecialchars($lyric['text'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 text-white">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <p>Chưa có lời bài hát</p>
                        <a href="/webnghenhac/song/addLyrics/<?= $song['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Thêm lời bài hát
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!-- Toast Notification -->
<div id="toast" class="toast"></div>

<!-- Player Init -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Hàm hiển thị thông báo
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.className = `toast show ${type}`;
        setTimeout(() => {
            toast.className = 'toast';
        }, 3000);
    }

    // Khởi tạo Plyr
    const player = new Plyr('#player', {
        controls: ['play', 'progress', 'current-time', 'duration', 'mute', 'volume', 'settings', 'fullscreen'],
        settings: ['speed'],
        autoplay: true,
        loop: { active: localStorage.getItem('repeatMode') === 'true' }
    });

    // Xử lý lỗi âm thanh
    player.on('error', () => {
        showToast('Không thể tải bài hát. Vui lòng thử lại!', 'error');
    });

    // Thích bài hát
    const likeBtn = document.getElementById('likeBtn');
    const likeIcon = document.getElementById('likeIcon'); // Lấy tham chiếu đến thẻ <img> icon
    const likeCountSpan = document.getElementById('likeCount'); // Lấy tham chiếu đến span chứa số lượt thích

    // Hàm để hiển thị toast notification (cần được định nghĩa ở đâu đó trong dự án của bạn)
    function showToast(message, type = 'info') {
        console.log(`Toast (${type}): ${message}`);
        // Thay thế bằng hàm showToast thực tế của bạn
        const toastContainer = document.getElementById('toastContainer');
        if (toastContainer) {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} mt-2`;
            toast.textContent = message;
            toastContainer.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    }

    if (likeBtn && likeIcon && likeCountSpan) { // Đảm bảo tất cả các phần tử tồn tại
        // Khởi tạo trạng thái ban đầu của nút like khi trang tải
        // Bạn cần một biến PHP để biết bài hát này đã được người dùng thích hay chưa
        const isLikedInitially = <?php echo json_encode($isSongLikedByUser ?? false); ?>; // Giả định bạn có biến này từ PHP
        if (isLikedInitially) {
            likeIcon.src = '/webnghenhac/app/assets/uploads/image/like.png'; // Icon đã thích
            likeBtn.classList.add('liked'); // Thêm class 'liked' nếu đã thích
        } else {
            likeIcon.src = '/webnghenhac/app/assets/uploads/image/nolike.png'; // Icon chưa thích
            likeBtn.classList.remove('liked');
        }

        likeBtn.addEventListener('click', () => {
            <?php if (isset($_SESSION['account_id'])): ?>
                fetch('/webnghenhac/song/toggleLike/<?= $song['id'] ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
                    }
                })
                .then(res => {
                    if (!res.ok) {
                        // Xử lý lỗi HTTP (ví dụ: 403 Forbidden nếu CSRF token không hợp lệ)
                        return res.json().then(err => { throw new Error(err.message || `Lỗi HTTP: ${res.status}`); });
                    }
                    return res.json();
                })
                .then(data => {
                    if (data.success) {
                        likeCountSpan.textContent = data.likeCount; // Cập nhật số lượt thích

                        // Cập nhật icon và class dựa trên hành động
                        if (data.action === 'liked') {
                            likeIcon.src = '/webnghenhac/app/assets/uploads/image/like.png'; // Icon đã thích
                            likeBtn.classList.add('liked'); // Thêm class 'liked'
                            
                            // Thêm animation
                            likeBtn.classList.add('animate__animated', 'animate__heartBeat');
                            showToast('Đã thích bài hát!');
                            // Xóa animation class sau khi hoàn thành
                            setTimeout(() => {
                                likeBtn.classList.remove('animate__animated', 'animate__heartBeat');
                            }, 1000); // 1000ms = 1 giây, phù hợp với thời lượng animation
                        } else {
                            likeIcon.src = '/webnghenhac/app/assets/uploads/image/nolike.png'; // Icon chưa thích
                            likeBtn.classList.remove('liked'); // Xóa class 'liked'
                            showToast('Đã bỏ thích bài hát!');
                        }
                    } else {
                        showToast(data.message || 'Không thể thực hiện thao tác!', 'error');
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi tương tác với server:', error);
                    showToast('Lỗi kết nối hoặc lỗi server: ' + error.message, 'error');
                });
            <?php else: ?>
                // Nếu người dùng chưa đăng nhập, chuyển hướng đến trang đăng nhập
                showToast('Bạn cần đăng nhập để thích bài hát!', 'info');
                setTimeout(() => {
                    window.location.href = '/webnghenhac/account/login';
                }, 1500); // Chuyển hướng sau 1.5 giây để người dùng đọc thông báo
            <?php endif; ?>
        });
    } else {
        console.warn("Nút 'likeBtn', 'likeIcon' hoặc 'likeCount' không tìm thấy trên trang.");
    }

    // Thêm vào thư viện
    const addToLibraryBtn = document.getElementById('addToLibraryBtn');
    if (addToLibraryBtn) {
        addToLibraryBtn.addEventListener('click', () => {
            <?php if (isset($_SESSION['account_id'])): ?>
                fetch('/webnghenhac/song/addToLibrary/<?= $song['id'] ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        addToLibraryBtn.classList.add('added');
                        addToLibraryBtn.innerHTML = '<i class="fas fa-check"></i>';
                        addToLibraryBtn.disabled = true;
                        showToast(data.message);
                    } else {
                        showToast(data.message || 'Không thể thêm bài hát!', 'error');
                    }
                })
                .catch(() => showToast('Lỗi kết nối, vui lòng thử lại!', 'error'));
            <?php else: ?>
                window.location.href = '/webnghenhac/account/login';
            <?php endif; ?>
        });
    }

    // Bật/tắt chế độ lặp lại
    const repeatBtn = document.getElementById('repeatBtn');

    if (repeatBtn) {
    const isRepeat = localStorage.getItem('repeatMode') === 'true';
    const repeatIcon = repeatBtn.querySelector('img'); // Lấy thẻ <img>

    // Thiết lập trạng thái ban đầu cho nút lặp lại
    if (isRepeat) {
        repeatBtn.classList.add('active');
        repeatIcon.src = '/webnghenhac/app/assets/uploads/image/active-repeat.png'; // Biểu tượng lặp lại bật
        // Cập nhật trạng thái loop của player
        if (typeof player !== 'undefined' && player.loop) {
            player.loop.active = true;
        }
    }

    // Thêm sự kiện click cho nút lặp lại
    repeatBtn.addEventListener('click', () => {
        const isActive = repeatBtn.classList.toggle('active');
        localStorage.setItem('repeatMode', isActive);
        
        // Cập nhật trạng thái loop của trình phát nhạc
        if (typeof player !== 'undefined' && player.loop) {
            player.loop.active = isActive;
        }

        // Cập nhật hiển thị ảnh dựa trên trạng thái active
        if (repeatIcon) {
            if (isActive) {
                repeatIcon.src = '/webnghenhac/app/assets/uploads/image/active-repeat.png'; // Biểu tượng lặp lại bật
                showToast('Đã bật chế độ lặp lại!');
            } else {
                repeatIcon.src = '/webnghenhac/app/assets/uploads/image/repeat.png'; // Biểu tượng lặp lại tắt
                showToast('Đã tắt chế độ lặp lại!');
            }
        }
    });
}
    // Gửi bình luận
    const commentForm = document.getElementById('commentForm');
if (commentForm) {
    commentForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(commentForm);

        fetch('/webnghenhac/song/addComment', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const commentsList = document.getElementById('commentsList');
                const newComment = `
                    <div class="comment-card animate__animated animate__fadeIn" id="comment-${data.commentId}">
                        <div class="comment-avatar">
                            <span class="math-inline">${data.username.charAt(0).toUpperCase()}</span>
                        </div>
                        <div class="comment-body">
                            <div class="comment-header">
                                <span class="comment-author">${data.username}</span>
                                <span class="comment-time">Vừa xong</span>
                                <button class="btn-delete-comment" data-comment-id="${data.commentId}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                            <div class="comment-content">
                                ${data.content.replace(/\n/g, '<br>')}
                            </div>
                        </div>
                    </div>`;

                // Thêm bình luận mới ngay phía dưới bình luận hiện có
                commentsList.insertAdjacentHTML('beforeend', newComment);

                // Đặt lại form và tập trung vào textarea
                commentForm.reset();
                commentForm.querySelector('textarea').focus();
                document.getElementById(`comment-${data.commentId}`).scrollIntoView({ behavior: 'smooth' });
                showToast('Bình luận đã được gửi!');
            } else {
                showToast(data.message || 'Không thể gửi bình luận!', 'error');
            }
        })
        .catch(() => showToast('Lỗi kết nối, vui lòng thử lại!', 'error'));
    });
}

    // Ẩn/hiện bình luận
    const toggleBtn = document.getElementById('toggleComments');
    const commentsList = document.getElementById('commentsList');
    if (toggleBtn && commentsList) {
        toggleBtn.addEventListener('click', () => {
            commentsList.classList.toggle('show-comments');
            const icon = toggleBtn.querySelector('i');
            icon.classList.toggle('fa-chevron-up');
            icon.classList.toggle('fa-chevron-down');
        });
    }

    // Xóa bình luận
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-delete-comment');
        if (btn) {
            const commentId = btn.dataset.commentId;
            if (confirm('Bạn có chắc muốn xóa bình luận này không?')) {
                fetch('/webnghenhac/song/deleteComment/' + commentId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const commentEl = document.getElementById('comment-' + commentId);
                        commentEl.classList.add('animate__animated', 'animate__fadeOut');
                        setTimeout(() => {
                            commentEl.remove();
                            if (document.querySelectorAll('.comment-card').length === 0) {
                                commentsList.innerHTML = `
                                    <div class="no-comments">
                                        <i class="far fa-comment-dots"></i> Chưa có bình luận nào
                                    </div>`;
                            }
                        }, 500);
                        showToast('Bình luận đã được xóa!');
                    } else {
                        showToast(data.message || 'Không thể xóa bình luận!', 'error');
                    }
                })
                .catch(() => showToast('Lỗi kết nối, vui lòng thử lại!', 'error'));
            }
        }
    });

    // Chia sẻ bài hát
    if (shareBtn) {
        shareBtn.addEventListener('click', () => {
            // Lấy thông tin bài hát đang phát từ fixed-bottom player
            // Ưu tiên thông tin từ global_player nếu nó đang hiển thị một bài hát
            const playerSongTitleElement = document.getElementById('playerSongTitle');
            const playerArtistNameElement = document.getElementById('playerArtistName');
            const playerCoverArtElement = document.getElementById('playerCoverArt');

            let shareTitle = 'Nghe bài hát tuyệt vời này!';
            let shareText = 'Hãy cùng khám phá âm nhạc!';
            let shareUrl = window.location.href; // Mặc định là URL hiện tại

            // Kiểm tra xem global player có đang hiển thị thông tin bài hát không
            if (playerSongTitleElement && playerSongTitleElement.textContent && playerSongTitleElement.textContent !== 'Chưa có bài hát') {
                const songTitle = playerSongTitleElement.textContent;
                const artistName = playerArtistNameElement ? playerArtistNameElement.textContent : '';
                const songId = playerSongTitleElement.dataset.songId; // Lấy ID bài hát nếu có

                shareTitle = `Nghe bài hát: ${songTitle}`;
                shareText = `Đang nghe "${songTitle}" bởi ${artistName || 'Nghệ sĩ không xác định'}.`;
                
                // Tạo URL chia sẻ cụ thể cho bài hát đang phát (nếu có ID)
                if (songId) {
                    shareUrl = `${window.location.origin}/webnghenhac/song/play/${songId}`;
                } else {
                    shareUrl = window.location.href; // Fallback về URL hiện tại
                }

            } else {
                // Nếu global player không có bài hát, sử dụng thông tin từ PHP (chỉ có trên trang chi tiết)
                // Lưu ý: Các biến PHP này chỉ có sẵn nếu script được nhúng trực tiếp vào file PHP
                // và các biến `song`, `artist_name` đã được định nghĩa.
                <?php if (isset($song['nameSong'])): ?>
                    shareTitle = 'Nghe bài hát: <?= addslashes($song['nameSong']) ?>';
                    shareText = 'Đang nghe <?= addslashes($song['nameSong']) ?> bởi <?= addslashes($song['artist_name'] ?? '') ?>';
                    shareUrl = window.location.href;
                <?php endif; ?>
            }

            // Sử dụng Web Share API nếu có
            if (navigator.share) {
                navigator.share({
                    title: shareTitle,
                    text: shareText,
                    url: shareUrl
                }).catch(err => {
                    // Người dùng có thể hủy chia sẻ, hoặc có lỗi xảy ra
                    if (err.name !== 'AbortError') { // AbortError là khi người dùng hủy
                        console.error('Lỗi khi chia sẻ:', err);
                        showToast('Không thể chia sẻ bài hát này!', 'error');
                    }
                });
            } else {
                // Fallback cho trình duyệt không hỗ trợ Web Share API
                // Hiển thị một modal hoặc menu chia sẻ tùy chỉnh
                console.log("Web Share API không được hỗ trợ. Sử dụng fallback.");
                // Bạn có thể tùy chỉnh các lựa chọn chia sẻ ở đây
                
                const currentShareUrl = encodeURIComponent(shareUrl);
                const currentShareTitle = encodeURIComponent(shareTitle);
                const currentShareText = encodeURIComponent(shareText);

                // Mở cửa sổ chia sẻ tùy chọn
                const shareOptions = [
                    { name: 'Facebook', url: `https://www.facebook.com/sharer/sharer.php?u=${currentShareUrl}` },
                    { name: 'Twitter', url: `https://twitter.com/intent/tweet?text=${currentShareText}&url=${currentShareUrl}` },
                    { name: 'LinkedIn', url: `https://www.linkedin.com/shareArticle?mini=true&url=${currentShareUrl}&title=${currentShareTitle}&summary=${currentShareText}` },
                    // Thêm các dịch vụ khác nếu bạn muốn
                ];

                let shareHtml = `
                    <div style="padding: 20px; text-align: center;">
                        <h4>Chia sẻ bài hát</h4>
                        <p>${shareTitle}</p>
                        <button class="btn btn-primary my-2" onclick="window.open('${shareOptions[0].url}', '_blank', 'width=600,height=400');">Chia sẻ lên Facebook</button><br>
                        <button class="btn btn-info my-2" onclick="window.open('${shareOptions[1].url}', '_blank', 'width=600,height=400');">Chia sẻ lên X (Twitter)</button><br>
                        <button class="btn btn-secondary my-2" onclick="
                            const urlToCopy = decodeURIComponent('${currentShareUrl}');
                            navigator.clipboard.writeText(urlToCopy).then(() => {
                                showToast('Đã sao chép liên kết!', 'success');
                            }).catch(err => {
                                console.error('Lỗi khi sao chép:', err);
                                showToast('Không thể sao chép liên kết!', 'error');
                            });
                        ">Sao chép liên kết</button>
                    </div>
                `;
                
                // Bạn có thể hiển thị shareHtml này trong một modal (ví dụ: Bootstrap Modal)
                // Hoặc đơn giản là mở cửa sổ Facebook như trước
                // Ví dụ:
                window.open(shareOptions[0].url, '_blank', 'width=600,height=400');
                showToast('Web Share API không được hỗ trợ. Đã mở Facebook để chia sẻ.', 'info');
            }
        });
    }if (shareBtn) {
        shareBtn.addEventListener('click', () => {
            // Lấy thông tin bài hát đang phát từ fixed-bottom player
            // Ưu tiên thông tin từ global_player nếu nó đang hiển thị một bài hát
            const playerSongTitleElement = document.getElementById('playerSongTitle');
            const playerArtistNameElement = document.getElementById('playerArtistName');
            const playerCoverArtElement = document.getElementById('playerCoverArt');

            let shareTitle = 'Nghe bài hát tuyệt vời này!';
            let shareText = 'Hãy cùng khám phá âm nhạc!';
            let shareUrl = window.location.href; // Mặc định là URL hiện tại

            // Kiểm tra xem global player có đang hiển thị thông tin bài hát không
            if (playerSongTitleElement && playerSongTitleElement.textContent && playerSongTitleElement.textContent !== 'Chưa có bài hát') {
                const songTitle = playerSongTitleElement.textContent;
                const artistName = playerArtistNameElement ? playerArtistNameElement.textContent : '';
                const songId = playerSongTitleElement.dataset.songId; // Lấy ID bài hát nếu có

                shareTitle = `Nghe bài hát: ${songTitle}`;
                shareText = `Đang nghe "${songTitle}" bởi ${artistName || 'Nghệ sĩ không xác định'}.`;
                
                // Tạo URL chia sẻ cụ thể cho bài hát đang phát (nếu có ID)
                if (songId) {
                    shareUrl = `${window.location.origin}/webnghenhac/song/play/${songId}`;
                } else {
                    shareUrl = window.location.href; // Fallback về URL hiện tại
                }

            } else {
                // Nếu global player không có bài hát, sử dụng thông tin từ PHP (chỉ có trên trang chi tiết)
                // Lưu ý: Các biến PHP này chỉ có sẵn nếu script được nhúng trực tiếp vào file PHP
                // và các biến `song`, `artist_name` đã được định nghĩa.
                <?php if (isset($song['nameSong'])): ?>
                    shareTitle = 'Nghe bài hát: <?= addslashes($song['nameSong']) ?>';
                    shareText = 'Đang nghe <?= addslashes($song['nameSong']) ?> bởi <?= addslashes($song['artist_name'] ?? '') ?>';
                    shareUrl = window.location.href;
                <?php endif; ?>
            }

            // Sử dụng Web Share API nếu có
            if (navigator.share) {
                navigator.share({
                    title: shareTitle,
                    text: shareText,
                    url: shareUrl
                }).catch(err => {
                    // Người dùng có thể hủy chia sẻ, hoặc có lỗi xảy ra
                    
                });
            } else {
                // Fallback cho trình duyệt không hỗ trợ Web Share API
                // Hiển thị một modal hoặc menu chia sẻ tùy chỉnh
                console.log("Web Share API không được hỗ trợ. Sử dụng fallback.");
                // Bạn có thể tùy chỉnh các lựa chọn chia sẻ ở đây
                
                const currentShareUrl = encodeURIComponent(shareUrl);
                const currentShareTitle = encodeURIComponent(shareTitle);
                const currentShareText = encodeURIComponent(shareText);

                // Mở cửa sổ chia sẻ tùy chọn
                const shareOptions = [
                    { name: 'Facebook', url: `https://www.facebook.com/sharer/sharer.php?u=${currentShareUrl}` },
                    { name: 'Twitter', url: `https://twitter.com/intent/tweet?text=${currentShareText}&url=${currentShareUrl}` },
                    { name: 'LinkedIn', url: `https://www.linkedin.com/shareArticle?mini=true&url=${currentShareUrl}&title=${currentShareTitle}&summary=${currentShareText}` },
                    // Thêm các dịch vụ khác nếu bạn muốn
                ];

                let shareHtml = `
                    <div style="padding: 20px; text-align: center;">
                        <h4>Chia sẻ bài hát</h4>
                        <p>${shareTitle}</p>
                        <button class="btn btn-primary my-2" onclick="window.open('${shareOptions[0].url}', '_blank', 'width=600,height=400');">Chia sẻ lên Facebook</button><br>
                        <button class="btn btn-info my-2" onclick="window.open('${shareOptions[1].url}', '_blank', 'width=600,height=400');">Chia sẻ lên X (Twitter)</button><br>
                        <button class="btn btn-secondary my-2" onclick="
                            const urlToCopy = decodeURIComponent('${currentShareUrl}');
                            navigator.clipboard.writeText(urlToCopy).then(() => {
                                showToast('Đã sao chép liên kết!', 'success');
                            }).catch(err => {
                                console.error('Lỗi khi sao chép:', err);
                                showToast('Không thể sao chép liên kết!', 'error');
                            });
                        ">Sao chép liên kết</button>
                    </div>
                `;
                
                // Bạn có thể hiển thị shareHtml này trong một modal (ví dụ: Bootstrap Modal)
                // Hoặc đơn giản là mở cửa sổ Facebook như trước
                // Ví dụ:
                window.open(shareOptions[0].url, '_blank', 'width=600,height=400');
                showToast('Web Share API không được hỗ trợ. Đã mở Facebook để chia sẻ.', 'info');
            }
        });
    }

    const audioPlayer = document.getElementById('player');
    const lyricLines = document.querySelectorAll('.lyric-line');

    if (!audioPlayer) return;

    // Highlight lyric hiện tại
    function highlightLyric(time) {
    // Bỏ highlight tất cả
    lyricLines.forEach(line => line.classList.remove('active'));

    // Tìm lyric phù hợp với thời gian hiện tại
    for (let i = lyricLines.length - 1; i >= 0; i--) {
        const lineTime = parseFloat(lyricLines[i].dataset.time);
        if (time >= lineTime) {
            lyricLines[i].classList.add('active');
            
            break; // Kết thúc vòng lặp khi tìm thấy dòng phù hợp
        }
    }
}
    // Thêm sự kiện cho nút hiển thị lời bài hát
const showLyricsBtn = document.querySelector('.show-lyrics-btn');
const lyricsDisplay = document.getElementById('lyrics-display');

if (showLyricsBtn) {
    showLyricsBtn.addEventListener('click', () => {
        if (lyricsDisplay.style.display === "none" || lyricsDisplay.style.display === "") {
            lyricsDisplay.style.display = "block"; // Hiển thị lời bài hát
        } else {
            lyricsDisplay.style.display = "none"; // Ẩn lời bài hát
            showLyricsBtn.innerHTML = '<img src="/webnghenhac/app/assets/uploads/image/lyrics.png" alt="Lời bài hát" class="like-icon">'; 
        }
    });
}


    // Theo dõi sự kiện timeupdate của audio
    audioPlayer.addEventListener('timeupdate', function() {
        highlightLyric(audioPlayer.currentTime);
    });

    // Click vào lyric để nhảy đến thời điểm tương ứng
    lyricLines.forEach(line => {
        line.addEventListener('click', function() {
            const time = parseFloat(this.dataset.time);
            audioPlayer.currentTime = time;
            highlightLyric(time);
        });
    });

    // Thêm vào phần script của player
    function seekToTime(time) {
        if (audioPlayer) {
            audioPlayer.currentTime = parseFloat(time); // Chuyển đổi rõ ràng sang float
            audioPlayer.play();
        }
    }

    // Highlight lyric hiện tại (duplicate function - keeping one)
    function highlightCurrentLyric(time) {
        lyricLines.forEach(line => line.classList.remove('active'));
        for (let i = lyricLines.length - 1; i >= 0; i--) {
            const lineTime = parseFloat(line.dataset.time);
            if (time >= lineTime) {
                line.classList.add('active');
                line.scrollIntoView({ behavior: 'smooth', block: 'center' });
                break;
            }
        }
    }

    // Theo dõi sự kiện timeupdate của audio (duplicate listener - keeping one)
    if (audioPlayer) {
        audioPlayer.addEventListener('timeupdate', function() {
            highlightCurrentLyric(this.currentTime);
        });
    }

    const relatedSongsData = <?php echo json_encode($relatedSongs); ?>;
    const currentSongId = <?php echo json_encode($song['id']); ?>;
    const tracks = relatedSongsData.map(relatedSong => `/webnghenhac/song/stream/${relatedSong.id}`);
    let currentTrackIndex = relatedSongsData.findIndex(relatedSong => relatedSong.id == currentSongId);

    if (currentTrackIndex === -1 && tracks.length > 0) {
        currentTrackIndex = 0;
    } else if (currentTrackIndex === -1 && tracks.length === 0) {
        console.warn('Không có bài hát liên quan để phát.');
    }

    const nextBtn = document.getElementById('nextBtn');
    const rewindBtn = document.getElementById('rewindBtn');

    function loadAndPlayTrack(index) {
    if (index >= 0 && index < tracks.length) {
        const newSource = {
            type: 'audio',
            sources: [{
                src: tracks[index],
                type: 'audio/mp3',
            }],
        };

        player.stop(); // 🔁 Dừng bài hiện tại trước khi chuyển bài mới
        player.source = newSource;

        // Đợi plyr xử lý lại source, rồi mới play
        player.once('ready', () => {
            player.play();
        });

        const currentRelatedSong = relatedSongsData[index];
        if (currentRelatedSong) {
            const songTitleElement = document.querySelector('.song-title');
            const songArtistElement = document.querySelector('.song-artist');
            const songCoverElement = document.querySelector('.song-cover-art img');

            if (songTitleElement) songTitleElement.textContent = currentRelatedSong.nameSong;
            if (songArtistElement) {
                songArtistElement.innerHTML = `<i class="fas fa-microphone-alt"></i> ${currentRelatedSong.artist_name || 'Ca sĩ chưa cập nhật'}`;
            }
            if (songCoverElement) {
                songCoverElement.src = currentRelatedSong.image ? `/webnghenhac/${currentRelatedSong.image}` : '/webnghenhac/assets/uploads/covers/default-song-cover.jpg';
                songCoverElement.alt = currentRelatedSong.nameSong;
            }

            history.pushState(null, currentRelatedSong.nameSong, `/webnghenhac/song/play/${currentRelatedSong.id}`);
        }
    } else {
        console.warn('Chỉ số bài hát không hợp lệ:', index);
    }
}

    function playNextTrack() {
        if (tracks.length > 0) {
            currentTrackIndex = (currentTrackIndex + 1) % tracks.length;
            loadAndPlayTrack(currentTrackIndex);
        }
    }

    function playPreviousTrack() {
        if (tracks.length > 0) {
            currentTrackIndex = (currentTrackIndex - 1 + tracks.length) % tracks.length;
            loadAndPlayTrack(currentTrackIndex);
        }
    }

    if (nextBtn) nextBtn.addEventListener('click', playNextTrack);
    if (rewindBtn) rewindBtn.addEventListener('click', playPreviousTrack);

// Tự động chuyển bài khi hết bài hiện tại
player.on('ended', () => {
    playNextTrack();
});
});

const songCoverArt = document.querySelector('.song-cover-art');
    const playerElement = document.getElementById('player');
    const playIconSrc = '/webnghenhac/app/assets/uploads/image/play1.png';
    const pauseIconSrc = '/webnghenhac/app/assets/uploads/image/pause1.png';
    let playOverlay;

    if (songCoverArt && playerElement) {
        // Create the play overlay dynamically if it doesn't exist
        playOverlay = songCoverArt.querySelector('.play-overlay');
        if (!playOverlay) {
            playOverlay = document.createElement('div');
            playOverlay.classList.add('play-overlay');
            playOverlay.id = 'playOverlayBtn';
            const playImg = document.createElement('img');
            playImg.src = playIconSrc;
            playImg.alt = 'Play';
            playImg.classList.add('overlay-icon');
            playImg.id = 'playPauseIcon';
            playOverlay.appendChild(playImg);
            songCoverArt.appendChild(playOverlay);
        }

        songCoverArt.addEventListener('click', () => {
            const overlayIcon = playOverlay.querySelector('.overlay-icon');

            if (playerElement.paused) {
                playerElement.play();
                if (overlayIcon) {
                    overlayIcon.src = pauseIconSrc;
                    overlayIcon.alt = 'Pause';
                }
            } else {
                playerElement.pause();
                if (overlayIcon) {
                    overlayIcon.src = playIconSrc;
                    overlayIcon.alt = 'Play';
                }
            }
        });
    }

</script>