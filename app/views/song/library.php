<?php include 'app/views/shares/header.php'; ?>
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/library.css">
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<div class="library-container">
    <h2 class="library-title"><i class="fas fa-music"></i> Thư viện nhạc của Tôi</h2>


    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success animate__animated animate__fadeIn">
            <?= htmlspecialchars($_SESSION['success']) ?>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger animate__animated animate__fadeIn">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (!isset($_SESSION['account_id'])): ?>
        <div class="login-prompt">
            <p><i class="fas fa-info-circle"></i> Vui lòng <a href="/webnghenhac/account/login">đăng nhập</a> để xem thư viện nhạc của bạn.</p>
        </div>
    <?php else: ?>
        


<div class="playlist-controls d-flex align-items-center gap-3"> <button id="repeatBtn" class="control-btn" title="Bật/tắt lặp lại">
        <i class="fas fa-redo-alt control-icon"></i> <span class="control-btn-text d-none d-md-inline">Lặp lại</span> </button>

    <button id="shuffleBtn" class="control-btn" title="Phát ngẫu nhiên">
        <i class="fas fa-random control-icon"></i> <span class="control-btn-text d-none d-md-inline">Ngẫu nhiên</span> </button>

    <button class="control-btn" data-bs-toggle="modal" data-bs-target="#createPlaylistModal" title="Tạo Playlist mới">
        <i class="fas fa-plus control-icon"></i> <span class="control-btn-text d-none d-md-inline">Tạo Playlist</span> </button>

    <button class="btn btn-primary ms-auto modern-view" onclick="viewSavedPlaylists()" data-bs-toggle="modal" data-bs-target="#savedPlaylistsModal" title="Xem các Playlist đã lưu của bạn">
        <i class="fas fa-list-ul me-2"></i> Xem Playlist đã lưu
    </button>
</div>
<div class="saved-playlist-display mt-4">
    <h3 class="library-title"><i class="fas fa-list-ul"></i> Playlist đã tạo</h3>
    <div id="displayPlaylists" class="row g-3"></div>
</div>

<div class="saved-songs-display mt-4">
    <h3 class="saved-songs-title"><i class="fas fa-music"></i> Các bài hát đã lưu</h3> <br>
    <div id="displaySavedSongs" class="row g-3"></div>
</div>

 <div class="song-list">
    <?php if (empty($songs)): ?>
        <div class="no-songs">
            <i class="fas fa-music fa-2x mb-2"></i>
            <p>Thư viện của bạn đang trống. Thêm bài hát bằng cách nhấn nút "+" trong trang phát nhạc!</p>
        </div>
    <?php else: ?>
        
        <?php foreach ($songs as $song): ?> 
            <div class="song-item"> 
                <a href="/webnghenhac/song/play/<?= htmlspecialchars($song->id) ?>" class="text-decoration-none song-card-link">
                    <div class="card h-100 rounded-4 text-white song-card" style="background-color: #001642;">
                        <img src="<?= htmlspecialchars($song->image ? '/webnghenhac/' . $song->image : '/webnghenhac/assets/uploads/covers/default-song-cover.jpg') ?>"
                             class="card-img-top rounded-top-4"
                             alt="Cover of <?= htmlspecialchars($song->nameSong) ?>">
                        <div class="card-body">
                            <h5 class="card-title mb-1"><?= htmlspecialchars($song->nameSong) ?></h5>
                            <p class="library-artist-album mb-1"><?= htmlspecialchars($song->artist_name) ?></p>
                            <div class="button-group">
                                <button class="btn remove-song-btn" data-song-id="<?= htmlspecialchars($song->id) ?>" aria-label="Xóa khỏi thư viện">
                                    <i class="fas fa-trash-alt"></i> <span class="button-text">Xóa</span>
                                </button>
                                <button 
                                    class="btn add-to-playlist-btn" 
                                    data-song-id="<?= htmlspecialchars($song->id) ?>"
                                    data-song-title="<?= htmlspecialchars($song->nameSong) ?>"
                                    data-artist-name="<?= htmlspecialchars($song->artist_name ?? '') ?>"
                                    data-image-src="<?= htmlspecialchars($song->image) ?>"
                                    aria-label="Thêm vào Playlist">
                                    <i class="fas fa-plus"></i> <span class="button-text">Thêm vào Playlist</span>
                                </button>


                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
    <?php endif; ?>
</div>

<!-- Modal Tạo Playlist -->
<div class="modal fade" id="createPlaylistModal" tabindex="-1" aria-labelledby="createPlaylistLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title" id="createPlaylistLabel">Tạo Playlist Mới</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <form id="createPlaylistForm">
          <div class="mb-3">
            <label for="playlistName" class="form-label">Tên Playlist</label>
            <input type="text" class="form-control" id="playlistName" placeholder="Nhập tên playlist" required>
          </div>
          <button type="submit" class="btn btn-success">Lưu Playlist</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Modal Xem Playlist -->
<div class="modal fade" id="savedPlaylistsModal" tabindex="-1" aria-labelledby="savedPlaylistsLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title" id="savedPlaylistsLabel">Danh sách Playlist đã lưu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body" id="playlistList">
        <!-- Nội dung danh sách playlist sẽ được thêm bằng JavaScript -->
      </div>
    </div>
  </div>
</div>

<!-- Modal chọn playlist -->
<div class="modal fade" id="savedPlaylistsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title">Chọn playlist</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body" id="playlistList">
        <!-- Danh sách playlist sẽ được render ở đây -->
      </div>
    </div>
  </div>
</div>


<!-- Modal để xem tất cả bài hát trong playlist -->
<div class="modal fade" id="savedSongsModal" tabindex="-1" aria-labelledby="savedSongsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="savedSongsModalLabel">Danh sách bài hát trong Playlist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="displaySavedSongs" class="row g-3"></div>
            </div>
        </div>
    </div>
</div>


<div id="toast" class="toast position-fixed bottom-0 end-0 m-3 bg-success text-white px-3 py-2 rounded shadow" style="z-index: 1056; display: none;"></div>

<script src="https://cdn.plyr.io/3.7.8/plyr.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        if (!toast) return;

        toast.textContent = message;
        toast.classList.remove('bg-success', 'bg-danger', 'bg-warning');

        if (type === 'error') {
            toast.classList.add('bg-danger');
        } else if (type === 'warning') {
            toast.classList.add('bg-warning');
        } else {
            toast.classList.add('bg-success');
        }

        toast.style.display = 'block';
        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
            toast.style.display = 'none';
        }, 3000);
    }

    // Bạn có thể kiểm tra hàm bằng:
    // showToast("Đây là thông báo!", "success");
    window.showToast = showToast; // Để gọi từ nơi khác
});


    // Xử lý xóa bài hát khỏi thư viện
    document.querySelectorAll('.remove-song-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const songId = this.dataset.songId;
            if (!confirm('Bạn có chắc muốn xóa bài hát này khỏi thư viện?')) return;

            fetch('/webnghenhac/song/removeFromLibrary/' + songId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const item = this.closest('.song-item');
                    item.classList.add('animate__animated', 'animate__fadeOut');
                    setTimeout(() => {
                        item.remove();
                        if (!document.querySelector('.song-item')) {
                            document.querySelector('.song-list').innerHTML = `
                                <div class="no-songs">
                                    <i class="fas fa-music fa-2x mb-2"></i>
                                    <p>Thư viện của bạn đang trống. Thêm bài hát bằng cách nhấn nút "+" trong trang phát nhạc!</p>
                                </div>`;
                        }
                    }, 500);
                    showToast('Đã xóa bài hát khỏi thư viện!');
                } else {
                    showToast(data.message || 'Không thể xóa bài hát!', 'error');
                }
            })
            .catch(() => showToast('Lỗi kết nối, vui lòng thử lại!', 'error'));
        });
    });

    // Xử lý repeat/shuffle
    const repeatBtn = document.getElementById('repeatBtn');
    if (repeatBtn) {
        const isRepeat = localStorage.getItem('repeatMode') === 'true';
        if (isRepeat) repeatBtn.classList.add('active');

        repeatBtn.addEventListener('click', () => {
            const isActive = repeatBtn.classList.toggle('active');
            localStorage.setItem('repeatMode', isActive);
            showToast(isActive ? 'Đã bật chế độ lặp lại!' : 'Đã tắt chế độ lặp lại!');
        });
    }

    const shuffleBtn = document.getElementById('shuffleBtn');
    if (shuffleBtn) {
        const isShuffle = localStorage.getItem('shuffleMode') === 'true';
        if (isShuffle) shuffleBtn.classList.add('active');

        shuffleBtn.addEventListener('click', () => {
            const isActive = shuffleBtn.classList.toggle('active');
            localStorage.setItem('shuffleMode', isActive);
            showToast(isActive ? 'Đã bật chế độ phát ngẫu nhiên!' : 'Đã tắt chế độ phát ngẫu nhiên!');
        });
    }

// Tạo playlist mới
// Lắng nghe sự kiện submit của form tạo playlist
document.getElementById('createPlaylistForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('playlistName').value.trim();
    if (!name) return;

    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
    // Kiểm tra nếu playlist với tên đã tồn tại
    if (playlists.find(p => p.name.toLowerCase() === name.toLowerCase())) {
        showToast('Tên playlist đã tồn tại!', 'error');
        return;
    }

    // Tạo playlist mới với ID duy nhất
    const newPlaylist = {
        id: Date.now(), // Hoặc bạn có thể dùng Math.random() nếu muốn
        name,
        created: new Date().toISOString(),
        songs: []
    };

    playlists.push(newPlaylist); // Thêm vào danh sách playlist
    localStorage.setItem('playlists', JSON.stringify(playlists)); // Lưu lại vào localStorage

    // Thông báo và reset form
    showToast(`Đã tạo playlist "${name}". Hãy thêm bài hát vào sau!`);
    document.getElementById('playlistName').value = '';
    bootstrap.Modal.getInstance(document.getElementById('createPlaylistModal')).hide();

    renderPlaylists(); // Cập nhật lại danh sách playlist trên giao diện
});


// Sự kiện hiển thị danh sách playlist khi bấm "Thêm vào playlist"
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.add-to-playlist-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            // Lưu bài hát hiện tại
            window.currentSongToAdd = {
                id: this.dataset.songId,
                title: this.dataset.songTitle,
                artist: this.dataset.artistName,
                image: this.dataset.imageSrc
            };

            const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
            const playlistList = document.getElementById('playlistList');

            if (playlists.length === 0) {
                playlistList.innerHTML = '<p class="text-center">Bạn chưa có playlist nào.</p>';
                return;
            }

            playlistList.innerHTML = playlists.map((playlist, index) => `
                <div class="playlist-item d-flex justify-content-between align-items-center mb-2">
                    <span>${playlist.name}</span>
                    <button class="btn btn-sm btn-success" onclick="addSongToPlaylist(${index})">Thêm</button>
                </div>
            `).join('');

            new bootstrap.Modal(document.getElementById('savedPlaylistsModal')).show();
        });
    });

    renderPlaylists();
});

// Hàm thêm bài hát vào playlist 
function addSongToPlaylist(playlistIndex) {
    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
    const playlist = playlists[playlistIndex];

    // Lấy thông tin bài hát đã lưu
    const { id, title, artist, image } = window.currentSongToAdd || {};

    // Kiểm tra xem bài hát có thông tin đầy đủ không
    if (!id || !title || !artist || !image) {
        showToast('Thiếu thông tin bài hát!', 'error');
        return;
    }


    // Kiểm tra bài hát đã có trong playlist chưa
    const exists = playlist.songs.some(song => song.id === id);
    if (exists) {
        showToast('Bài hát đã có trong playlist này!', 'warning');
        return;
    }

    // Thêm bài hát vào playlist
    playlist.songs.push({ id, title, artist, image });
    localStorage.setItem('playlists', JSON.stringify(playlists));

    showToast(`Đã thêm "${title}" vào playlist "${playlist.name}"!`);

    // Đóng modal
    const modalElement = document.getElementById('savedPlaylistsModal');
    const modalInstance = bootstrap.Modal.getInstance(modalElement);
    modalInstance.hide();

    // Cập nhật giao diện lại
    renderPlaylists();
}


// Hiển thị danh sách Playlist trong modal
function viewSavedPlaylists() {
    const playlistList = document.getElementById('playlistList');
    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');

    if (playlists.length === 0) {
        playlistList.innerHTML = '<p class="text-center">Bạn chưa có playlist nào.</p>';
        return;
    }

    playlistList.innerHTML = playlists.map((p, i) => `
        <div class="playlist-item p-3 border rounded mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">${p.name}</h5>
                    <small>${p.songs.length} bài hát</small>
                </div>
                <button class="btn btn-sm btn-danger" onclick="deletePlaylist(${i})">
                    <i class="fas fa-trash-alt"></i> Xóa
                </button>
            </div>
        </div>
    `).join('');
}

// Xóa playlist
function deletePlaylist(index) {
    if (!confirm("Bạn có chắc muốn xóa playlist này?")) return;

    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
    const deleted = playlists.splice(index, 1);
    localStorage.setItem('playlists', JSON.stringify(playlists));
    showToast(`Đã xóa playlist "${deleted[0].name}"`);
    viewSavedPlaylists();
    renderPlaylists();
}

// Hàm render các playlist chính
function renderPlaylists() {
    const container = document.getElementById('displayPlaylists');
    if (!container) return;

    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');

    if (playlists.length === 0) {
        container.innerHTML = '<p class="text-white">Chưa có playlist nào được tạo.</p>';
        return;
    }

    container.innerHTML = playlists.map(p => `
        <div class="col-md-4 mb-3">
            <div class="card bg-secondary text-white rounded-4 p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5>${p.name}</h5>
                    <p class="mb-1">${p.songs.length} bài hát</p>
                    <ul class="list-unstyled small">
                        ${
                            p.songs.length === 0 
                            ? '<li><em>Chưa có bài hát nào.</em></li>' 
                            : p.songs.slice(0, 3).map(song => `<li><i class="fas fa-music"></i> ${song.title} - ${song.artist}</li>`).join('')
                        }
                    </ul>
                </div>
                <button class="btn btn-sm btn-primary" onclick="viewPlaylistDetails(${p.id})">
                    <i class="fas fa-list-ul"></i> Xem tất cả bài hát
                </button>
            </div>
        </div>
    `).join('');
}


// Hàm hiển thị các bài hát đã lưu trong modal
function viewSavedSongs() {
    const container = document.getElementById('displaySavedSongsModal');
    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
    
    // Kiểm tra nếu không có playlist
    if (playlists.length === 0) {
        container.innerHTML = '<p class="text-muted">Không có playlist nào để hiển thị.</p>';
        return;
    }

    // Hiển thị các bài hát trong playlist
    container.innerHTML = playlists.map(playlist => `
        <div class="playlist-item p-3 border rounded mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">${playlist.name}</h5>
                    <small>${playlist.songs.length} bài hát</small>
                </div>
                <button class="btn btn-sm btn-primary" onclick="viewPlaylistDetails(${playlist.id})">
                    <i class="fas fa-list-ul"></i> Xem tất cả
                </button>
            </div>
        </div>
    `).join('');
}


// Gọi hàm render khi trang tải
document.addEventListener('DOMContentLoaded', function() {
    // Hiển thị bài hát đã lưu trong phần chính
    renderSavedSongs();
});


// Hàm hiển thị các bài hát trong playlist
function viewPlaylistDetails(playlistId) {
    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
    const playlist = playlists.find(p => p.id == playlistId);

    if (!playlist) {
        showToast('Không tìm thấy playlist!', 'error');
        return;
    }

// Tạo modal động để hiển thị
const modalHTML = `
<div class="modal fade" id="playlistDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content text-white" style="background: rgba(40, 40, 40, 0.8); backdrop-filter: blur(10px); border-radius: 1rem;">
      <div class="modal-header border-0">
        <h5 class="modal-title">${playlist.name} (${playlist.songs.length} bài hát)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ${playlist.songs.length === 0 ? `
          <p class="text-center">Playlist này chưa có bài hát nào</p>
        ` : `
          <div class="row g-4">
            ${playlist.songs.map(song => {
              // Hàm xử lý đường dẫn ảnh an toàn
              const getImagePath = (img) => {
                if (!img || img.trim() === '') return null;
                
                // Nếu là URL đầy đủ
                if (img.startsWith('http://') || img.startsWith('https://')) {
                  return img;
                }
                
                // Nếu đã có /uploads/ trong đường dẫn
                if (img.includes('/uploads/')) {
                  return `/webnghenhac${img.startsWith('/') ? '' : '/'}${img}`;
                }
                
                // Trường hợp thông thường
                return `/webnghenhac/uploads/image/${encodeURIComponent(img)}`;
              };

              const imagePath = getImagePath(song.image) || '/webnghenhac/assets/uploads/covers/default-song-cover.jpg';
              const songTitle = song.title || 'Bài hát không có tiêu đề';
              const songArtist = song.artist || 'Nghệ sĩ không xác định';

              return `
                <div class="col-md-6">
                  <div class="card h-100 shadow-sm" style="background: rgba(255,255,255,0.05); border-radius: 1rem; overflow: hidden;">
                    <div class="row g-0 h-100">
                      <!-- Phần hình ảnh với 3 lớp fallback -->
                      <div class="col-md-4 position-relative" style="min-height: 120px;">
                        <!-- Lớp 1: Placeholder ban đầu -->
                        <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center bg-dark">
                          <i class="fas fa-music text-white-50 fs-3"></i>
                        </div>
                        
                        <!-- Lớp 2: Ảnh chính -->
                        <img src="${imagePath}" 
                             class="position-absolute w-100 h-100 object-fit-cover"
                             alt="${songTitle}"
                             loading="lazy"
                             onerror="this.classList.add('d-none'); document.getElementById('fallback-${song.id}').classList.remove('d-none')"
                             onload="this.previousElementSibling.classList.add('d-none')">
                        
                        <!-- Lớp 3: Fallback khi ảnh lỗi -->
                        <div id="fallback-${song.id}" class="position-absolute w-100 h-100 d-none align-items-center justify-content-center bg-secondary bg-opacity-50">
                          <i class="fas fa-image text-white-50 fs-3"></i>
                        </div>
                        
                        <a href="/webnghenhac/song/play/${song.id}" class="stretched-link"></a>
                      </div>
                      
                      <!-- Phần thông tin -->
                      <div class="col-md-8 d-flex flex-column">
                        <div class="card-body p-3">
                          <h3 class="card-title text-white mb-1 fs-5 text-truncate">
                            <a href="/webnghenhac/song/play/${song.id}" class="text-white text-decoration-none">${songTitle}</a>
                          </h3>
                          <p class="card-text text-white-50 mb-2 text-truncate">${songArtist}</p>
                        </div>
                        <div class="mt-auto p-3">
                          <button class="btn btn-sm btn-outline-danger w-100" onclick="removeSongFromPlaylist(${playlistId}, ${song.id})">
                            <i class="fas fa-trash-alt me-1"></i> Xóa khỏi Playlist
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              `;
            }).join('')}
          </div>
        `}
      </div>
    </div>
  </div>
</div>
`;

// Script kiểm tra ảnh sau khi modal hiển thị
document.addEventListener('shown.bs.modal', function() {
  document.querySelectorAll('#playlistDetailsModal img').forEach(img => {
    if (!img.complete || img.naturalHeight === 0) {
      img.dispatchEvent(new Event('error'));
    }
  });
});




    // Thêm modal vào DOM
    const modalContainer = document.createElement('div');
    modalContainer.innerHTML = modalHTML;
    document.body.appendChild(modalContainer);

    // Hiển thị modal
    const modal = new bootstrap.Modal(document.getElementById('playlistDetailsModal'));
    modal.show();

    // Xóa modal khi đóng
    document.getElementById('playlistDetailsModal').addEventListener('hidden.bs.modal', function() {
        modalContainer.remove();
    });
}

function removeSongFromPlaylist(playlistId, songId) {
    if (!confirm('Bạn có chắc muốn xóa bài hát này khỏi playlist?')) return;

    const playlists = JSON.parse(localStorage.getItem('playlists') || '[]');
    const playlistIndex = playlists.findIndex(p => p.id == playlistId);
    
    if (playlistIndex === -1) {
        showToast('Không tìm thấy playlist!', 'error');
        return;
    }

    // Lọc ra bài hát cần xóa
    playlists[playlistIndex].songs = playlists[playlistIndex].songs.filter(song => song.id != songId);
    
    // Lưu lại vào localStorage
    localStorage.setItem('playlists', JSON.stringify(playlists));
    
    showToast('Đã xóa bài hát khỏi playlist!');
    
    // Đóng modal hiện tại và mở lại để cập nhật danh sách
    const modal = bootstrap.Modal.getInstance(document.getElementById('playlistDetailsModal'));
    modal.hide();
    
    // Mở lại modal với danh sách đã cập nhật
    setTimeout(() => viewPlaylistDetails(playlistId), 500);
}



</script>



