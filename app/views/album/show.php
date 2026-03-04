<?php include $_SERVER['DOCUMENT_ROOT'] . '/webnghenhac/app/views/shares/header.php'; ?>

<div class="container mt-4">
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Album Information -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <img src="<?= !empty($album['image']) ? htmlspecialchars('/webnghenhac/' . $album['image']) : '/webnghenhac/assets/uploads/image/default.jpg' ?>" 
                     class="card-img-top" 
                     alt="<?= htmlspecialchars($album['nameAlbum']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($album['nameAlbum']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($album['description']) ?></p>
                    <p class="text-muted">Nghệ sĩ: <?= htmlspecialchars($album['nameArtist']) ?></p>
                    <p class="text-muted">Ngày tạo: <?= date('d/m/Y', strtotime($album['created_at'])) ?></p>
                    
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                        <div class="btn-group">
                            <a href="/webNgheNhac/album/edit/<?= $album['id'] ?>" class="btn btn-sm btn-primary">Sửa</a>
                            <a href="/webNgheNhac/album/delete/<?= $album['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Bạn có chắc muốn xóa album này?')">Xóa</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Song List -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Danh sách bài hát</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($songs)): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tên bài hát</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($songs as $index => $song): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <a href="/webnghenhac/song/play/<?= $song['id'] ?>" 
                                               class="text-decoration-none song-card-link text-primary">
                                                <?= htmlspecialchars($song['nameSong']) ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">Album này chưa có bài hát nào.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/album/show.css">