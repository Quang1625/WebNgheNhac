<?php include 'app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-primary">Danh sách Album</h1>
        <?php if (SessionHelper::isAdmin()): ?>
        <a href="/webnghenhac/album/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Thêm Album
        </a>
        <?php endif; ?>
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

    <div class="d-flex flex-wrap justify-content-start"> <!-- Sử dụng Flexbox để hiển thị album nằm ngang -->
        <?php if (empty($albums)): ?>
            <div class="col-12 text-center py-5 text-white">
                <i class="fas fa-compact-disc fa-2x mb-2 d-block"></i>
                Không có album nào
            </div>
        <?php else: ?>
            <?php foreach ($albums as $album): ?>
                <div class="col-auto album-item"> <!-- Sử dụng col-auto để giữ chiều rộng -->
                    <a href="/webnghenhac/album/show/<?= $album['id'] ?>" class="text-decoration-none song-card-link">
                        <div class="card h-100 shadow-sm rounded-4 text-white song-card" style="background-color: #0c1a38;">
                            <div class="card-img-top position-relative" style="height: 180px; overflow: hidden;">
                            <img src="<?= !empty($album['image']) ? htmlspecialchars('/webnghenhac/' . $album['image']) : '/webnghenhac/assets/uploads/image/default.jpg' ?>" 
                                    alt="Ảnh bìa album" 
                                    class="w-100 h-100" 
                                    style="object-fit: cover;">
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="card-title mb-1"><?= htmlspecialchars($album['nameAlbum']) ?></h5>
                                    <p class="card-text text-white mb-2" style="font-size: 0.85rem;">
                                        <?= htmlspecialchars($album['artist_name'] ?? 'N/A') ?>
                                    </p>
                                </div>
                            </div>
                            <?php if (SessionHelper::isAdmin()): ?>
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <div class="d-flex justify-content-between"> <!-- Căn chỉnh giữa -->
                                    <a href="/webnghenhac/album/edit/<?= $album['id'] ?>" class="btn btn-outline-primary btn-sm" title="Sửa">
                                        <i class="fas fa-edit"></i> Sửa
                                    </a>
                                    <a href="/webnghenhac/album/delete/<?= $album['id'] ?>" class="btn btn-outline-danger btn-sm" title="Xóa" onclick="return confirm('Xóa album này?')">
                                        <i class="fas fa-trash-alt"></i> Xóa
                                    </a>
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

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/album/list.css">
