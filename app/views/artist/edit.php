
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                    <h2 class="mb-0"><i class="fas fa-user-edit me-2"></i> Chỉnh Sửa Nghệ Sĩ</h2>
                    <div class="divider"></div>
                </div>
                <div class="card-body p-4">

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="/webnghenhac/artist/edit/<?= intval($artist['id']) ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <div class="mb-3">
                            <label for="nameArtist" class="form-label fw-bold">Tên Nghệ Sĩ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nameArtist" name="nameArtist" 
                                   value="<?= htmlspecialchars($artist['nameArtist']) ?>" required>
                        </div>

                        

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ảnh Hiện Tại</label><br>
                            <?php if (!empty($artist['image'])): ?>
                                <img src="/webnghenhac/public/uploads/artists/<?= htmlspecialchars($artist['image']) ?>" 
                                     alt="<?= htmlspecialchars($artist['nameArtist']) ?>" 
                                     class="img-thumbnail mb-2" style="max-width: 200px;">
                                <input type="hidden" name="current_image" value="<?= htmlspecialchars($artist['image']) ?>">
                            <?php else: ?>
                                <p class="text-white">Không có ảnh</p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-bold">Chọn Ảnh Mới</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <small class="form-text text-muted">Bỏ qua nếu không muốn thay đổi ảnh.</small>
                        </div>

                        <div class="text-center mt-4">
                            <a href="/webnghenhac/artist" class="btn btn-secondary px-4 me-2">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Cập Nhật
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/artist/edit.css">