<?php include $_SERVER['DOCUMENT_ROOT'] . '/webnghenhac/app/views/shares/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Chỉnh sửa lời bài hát</h3>
                        <a href="/webnghenhac/song/play/<?= $song['id'] ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                    <h5 class="mt-2"><?= htmlspecialchars($song['nameSong']) ?></h5>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Nhập lời bài hát theo định dạng [giây] Lời bài hát hoặc nhập từng dòng
                    </div>

                    <form id="lyrics-form">
                        <div class="mb-3">
                            <label for="bulk-lyrics" class="form-label">Nhập hàng loạt lời bài hát:</label>
                            <textarea id="bulk-lyrics" class="form-control" rows="10" placeholder="[0.0] Lời bài hát đầu tiên\n[5.5] Lời bài hát thứ hai"></textarea>
                            <button type="button" id="parse-bulk-lyrics" class="btn btn-outline-secondary mt-2">
                                <i class="fas fa-sync"></i> Phân tích
                            </button>
                        </div>

                        <div id="lyrics-editor" class="mb-4">
                            <?php if (!empty($lyrics)): ?>
                                <?php foreach ($lyrics as $lyric): ?>
                                    <div class="lyric-item mb-3 p-3 border rounded bg-light">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-2">
                                                <label class="form-label small text-muted">Thời gian (giây)</label>
                                                <input type="number" step="0.1" class="form-control timecode"
                                                       value="<?= htmlspecialchars($lyric['timecode']) ?>"
                                                       placeholder="0.0" min="0">
                                            </div>
                                            <div class="col-md-8">
                                                <label class="form-label small text-muted">Lời bài hát</label>
                                                <textarea class="form-control lyric-text" rows="2"><?= htmlspecialchars($lyric['text']) ?></textarea>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger remove-lyric w-100">
                                                    <i class="fas fa-trash"></i> Xóa
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="lyric-item mb-3 p-3 border rounded bg-light">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-2">
                                            <label class="form-label small text-muted">Thời gian (giây)</label>
                                            <input type="number" step="0.1" class="form-control timecode" placeholder="0.0" min="0">
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label small text-muted">Lời bài hát</label>
                                            <textarea class="form-control lyric-text" rows="2" placeholder="Nhập lời bài hát"></textarea>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove-lyric w-100">
                                                <i class="fas fa-trash"></i> Xóa
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" id="add-lyric" class="btn btn-outline-primary">
                                <i class="fas fa-plus"></i> Thêm dòng
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Lưu lời bài hát
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="lyrics-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="me-auto">Thông báo</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toast = new bootstrap.Toast(document.getElementById('lyrics-toast'));

    // Thêm nút phân tích đơn giản (không cần thời gian)
    const bulkTextareaContainer = document.querySelector('#bulk-lyrics').parentNode;
    const simpleParseButton = document.createElement('button');
    simpleParseButton.type = 'button';
    simpleParseButton.id = 'parse-simple-lyrics';
    simpleParseButton.className = 'btn btn-outline-primary mt-2 ms-2';
    simpleParseButton.innerHTML = '<i class="fas fa-indent"></i> Phân tích không có thời gian';
    document.getElementById('parse-bulk-lyrics').after(simpleParseButton);

    // Xử lý sự kiện cho nút phân tích đơn giản
    document.getElementById('parse-simple-lyrics').addEventListener('click', function() {
        const bulkLyrics = document.getElementById('bulk-lyrics').value.trim();
        const lines = bulkLyrics.split('\n').filter(line => line.trim() !== '');
        const editor = document.getElementById('lyrics-editor');
        editor.innerHTML = '';

        // Tạo phần tử lyric cho mỗi dòng, để trống thời gian
        lines.forEach((line, index) => {
            const text = line.trim();
            
            // Bỏ qua định dạng [time] nếu có
            const cleanText = text.replace(/^\[\d+\.\d+\]\s*/, '');
            
            const newItem = document.createElement('div');
            newItem.className = 'lyric-item mb-3 p-3 border rounded bg-light';
            newItem.innerHTML = `
                <div class="row g-3 align-items-center">
                    <div class="col-md-2">
                        <label class="form-label small text-muted">Thời gian (giây)</label>
                        <input type="number" step="0.1" class="form-control timecode" placeholder="0.0" min="0">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small text-muted">Lời bài hát</label>
                        <textarea class="form-control lyric-text" rows="2">${cleanText}</textarea>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-lyric w-100">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </div>
                </div>
            `;
            editor.appendChild(newItem);
        });

        if (lines.length > 0) {
            showToast('Đã phân tích thành ' + lines.length + ' dòng lời bài hát!', 'success');
            
            // Thêm nút tự động cách thời gian
            addAutoTimeButton();
        } else {
            showToast('Vui lòng nhập lời bài hát!', 'error');
        }
    });

    // Hàm thêm nút tự động cách thời gian
    function addAutoTimeButton() {
        // Kiểm tra xem nút đã tồn tại chưa
        if (!document.getElementById('auto-time-spacing')) {
            const autoTimeBtn = document.createElement('button');
            autoTimeBtn.type = 'button';
            autoTimeBtn.id = 'auto-time-spacing';
            autoTimeBtn.className = 'btn btn-outline-warning me-2';
            autoTimeBtn.innerHTML = '<i class="fas fa-clock"></i> Tự động cách thời gian';
            
            // Thêm nút vào phần cuối form
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.parentNode.insertBefore(autoTimeBtn, submitBtn);
            
            // Xử lý sự kiện khi nhấn nút tự động cách thời gian
            autoTimeBtn.addEventListener('click', function() {
                const lyricItems = document.querySelectorAll('.lyric-item');
                
                // Tính toán thời gian trung bình mỗi dòng (giả sử bài hát 3 phút)
                const totalSeconds = 180; // 3 phút = 180 giây
                const averageTime = totalSeconds / lyricItems.length;
                
                // Gán thời gian cho từng dòng
                lyricItems.forEach((item, index) => {
                    const timecode = (averageTime * index).toFixed(1);
                    item.querySelector('.timecode').value = timecode;
                    
                    // Thêm hiệu ứng highlight
                    item.classList.add('highlight');
                    setTimeout(() => {
                        item.classList.remove('highlight');
                    }, 1500);
                });
                
                showToast('Đã tự động phân bổ thời gian!', 'success');
            });
        }
    }

    // Thêm dòng lyrics mới
    document.getElementById('add-lyric').addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'lyric-item mb-3 p-3 border rounded bg-light';
        newItem.innerHTML = `
            <div class="row g-3 align-items-center">
                <div class="col-md-2">
                    <label class="form-label small text-muted">Thời gian (giây)</label>
                    <input type="number" step="0.1" class="form-control timecode" placeholder="0.0" min="0">
                </div>
                <div class="col-md-8">
                    <label class="form-label small text-muted">Lời bài hát</label>
                    <textarea class="form-control lyric-text" rows="2" placeholder="Nhập lời bài hát"></textarea>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger remove-lyric w-100">
                        <i class="fas fa-trash"></i> Xóa
                    </button>
                </div>
            </div>
        `;
        document.getElementById('lyrics-editor').appendChild(newItem);
        newItem.scrollIntoView({ behavior: 'smooth' });
    });

    // Xóa dòng lyrics
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-lyric') || e.target.closest('.remove-lyric')) {
            const item = e.target.closest('.lyric-item');
            item.classList.add('animate__animated', 'animate__fadeOut');
            setTimeout(() => item.remove(), 300);
        }
    });

    // Phân tích lời bài hát hàng loạt
    document.getElementById('parse-bulk-lyrics').addEventListener('click', function() {
        const bulkLyrics = document.getElementById('bulk-lyrics').value.trim();
        const lines = bulkLyrics.split('\n');
        const editor = document.getElementById('lyrics-editor');
        editor.innerHTML = '';

        lines.forEach(line => {
            const match = line.match(/\[(\d+\.\d+)\]\s*(.+)/);
            if (match) {
                const timecode = parseFloat(match[1]);
                const text = match[2].trim();

                const newItem = document.createElement('div');
                newItem.className = 'lyric-item mb-3 p-3 border rounded bg-light';
                newItem.innerHTML = `
                    <div class="row g-3 align-items-center">
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Thời gian (giây)</label>
                            <input type="number" step="0.1" class="form-control timecode" value="${timecode}" placeholder="0.0" min="0">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small text-muted">Lời bài hát</label>
                            <textarea class="form-control lyric-text" rows="2">${text}</textarea>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-lyric w-100">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </div>
                    </div>
                `;
                editor.appendChild(newItem);
            }
        });

        if (lines.length > 0 && editor.children.length > 0) {
            showToast('Đã phân tích lời bài hát!', 'success');
            addAutoTimeButton();
        } else {
            showToast('Vui lòng nhập lời bài hát hợp lệ!', 'error');
        }
    });

    // Gửi form
    document.getElementById('lyrics-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const lyricsData = [];
        let isValid = true;
        let lastTimecode = -1;

        document.querySelectorAll('.lyric-item').forEach((item, index) => {
            const timecode = parseFloat(item.querySelector('.timecode').value);
            const text = item.querySelector('.lyric-text').value.trim();

            if (isNaN(timecode) || timecode < 0) {
                showToast(`Dòng ${index + 1}: Thời gian không hợp lệ`, 'error');
                item.querySelector('.timecode').classList.add('is-invalid');
                isValid = false;
            } else if (timecode <= lastTimecode) {
                showToast(`Dòng ${index + 1}: Thời gian phải lớn hơn dòng trước`, 'error');
                item.querySelector('.timecode').classList.add('is-invalid');
                isValid = false;
            } else if (!text) {
                showToast(`Dòng ${index + 1}: Lời bài hát không được để trống`, 'error');
                item.querySelector('.lyric-text').classList.add('is-invalid');
                isValid = false;
            } else {
                item.querySelector('.timecode').classList.remove('is-invalid');
                item.querySelector('.lyric-text').classList.remove('is-invalid');
                lyricsData.push({
                    timecode: timecode,
                    text: text
                });
                lastTimecode = timecode;
            }
        });

        if (!isValid) return;

        if (lyricsData.length === 0) {
            showToast('Vui lòng thêm ít nhất một dòng lời bài hát', 'error');
            return;
        }

        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
        submitBtn.disabled = true;

        fetch('/webnghenhac/song/saveLyrics/' + document.location.pathname.split('/').pop(), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify(lyricsData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Lưu lời bài hát thành công!', 'success');
                setTimeout(() => {
                    window.location.href = '/webnghenhac/song/play/' + document.location.pathname.split('/').pop();
                }, 1500);
            } else {
                showToast(data.message || 'Lỗi khi lưu lời bài hát', 'error');
            }
        })
        .catch(error => {
            showToast('Lỗi kết nối: ' + error.message, 'error');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Thêm nút phân tích theo độ dài bài hát
    const customTimeBtn = document.createElement('button');
    customTimeBtn.type = 'button';
    customTimeBtn.id = 'custom-time-setting';
    customTimeBtn.className = 'btn btn-outline-info mt-2 ms-2';
    customTimeBtn.innerHTML = '<i class="fas fa-music"></i> Phân bổ theo độ dài bài hát';
    document.getElementById('parse-simple-lyrics').after(customTimeBtn);

    // Xử lý sự kiện cho nút phân bổ theo độ dài bài hát
    document.getElementById('custom-time-setting').addEventListener('click', function() {
        // Tạo modal để nhập độ dài bài hát
        const modalHTML = `
            <div class="modal fade" id="songLengthModal" tabindex="-1" aria-labelledby="songLengthModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="songLengthModalLabel">Nhập độ dài bài hát</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="song-minutes" class="form-label">Phút:</label>
                                <input type="number" id="song-minutes" class="form-control" min="0" value="3">
                            </div>
                            <div class="mb-3">
                                <label for="song-seconds" class="form-label">Giây:</label>
                                <input type="number" id="song-seconds" class="form-control" min="0" max="59" value="0">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="button" class="btn btn-primary" id="apply-song-length">Áp dụng</button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Thêm modal vào body nếu chưa tồn tại
        if (!document.getElementById('songLengthModal')) {
            const modalContainer = document.createElement('div');
            modalContainer.innerHTML = modalHTML;
            document.body.appendChild(modalContainer);

            // Xử lý sự kiện khi nhấn nút áp dụng
            document.getElementById('apply-song-length').addEventListener('click', function() {
                const minutes = parseInt(document.getElementById('song-minutes').value) || 0;
                const seconds = parseInt(document.getElementById('song-seconds').value) || 0;
                const totalSeconds = minutes * 60 + seconds;
                
                if (totalSeconds <= 0) {
                    showToast('Vui lòng nhập độ dài bài hát hợp lệ!', 'error');
                    return;
                }
                
                // Phân bổ thời gian cho từng dòng lời bài hát
                distributeLyricTimes(totalSeconds);
                
                // Đóng modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('songLengthModal'));
                modal.hide();
            });
        }

        // Hiển thị modal
        const songLengthModal = new bootstrap.Modal(document.getElementById('songLengthModal'));
        songLengthModal.show();
    });

    // Hàm phân bổ thời gian cho lời bài hát dựa trên tổng thời gian
    function distributeLyricTimes(totalSeconds) {
        const lyricItems = document.querySelectorAll('.lyric-item');
        
        if (lyricItems.length === 0) {
            showToast('Vui lòng nhập lời bài hát trước!', 'error');
            return;
        }
        
        // Tính toán thời gian trung bình mỗi dòng
        const averageTime = totalSeconds / lyricItems.length;
        
        // Gán thời gian cho từng dòng
        lyricItems.forEach((item, index) => {
            const timecode = (averageTime * index).toFixed(1);
            item.querySelector('.timecode').value = timecode;
            
            // Thêm hiệu ứng highlight
            item.classList.add('highlight');
            setTimeout(() => {
                item.classList.remove('highlight');
            }, 1500);
        });
        
        showToast(`Đã phân bổ thời gian cho ${lyricItems.length} dòng lời!`, 'success');
    }

    function showToast(message, type = 'info') {
        const toastBody = document.querySelector('.toast-body');
        toastBody.textContent = message;

        const toastHeader = document.querySelector('.toast-header');
        toastHeader.className = 'toast-header';

        switch(type) {
            case 'success':
                toastHeader.classList.add('bg-success', 'text-white');
                break;
            case 'error':
                toastHeader.classList.add('bg-danger', 'text-white');
                break;
            default:
                toastHeader.classList.add('bg-primary', 'text-white');
        }

        toast.show();
    }
});
</script>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/song/lyrics_editor.css">
