<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Thêm Album | WebNgheNhac</title>
    <link rel="icon" href="/webnghenhac/app/assets/uploads/image/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"> <link rel="stylesheet" href="/webnghenhac/assets/uploads/css/album/create.css">
</head>
<body>

<div class="container py-5"> <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header text-center"> <h2 class="mb-0"><i class="fas fa-compact-disc me-2"></i>Thêm Album Mới</h2>
                </div>
                <div class="card-body px-4 py-4">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 animate__animated animate__fadeIn">
                            <?= htmlspecialchars($_SESSION['error']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <form action="/webnghenhac/album/create" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="nameAlbum" class="form-label text-white">Tên Album <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                <input type="text" class="form-control" id="nameAlbum" name="nameAlbum" required placeholder="Nhập tên album">
                                <div class="invalid-feedback">Vui lòng nhập tên album.</div> </div>
                        </div>

                        <div class="mb-3">
                            <label for="artist_id" class="form-label text-white">Nghệ sĩ <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <select class="form-select" id="artist_id" name="artist_id" required>
                                    <option value="" disabled selected>Chọn nghệ sĩ...</option>
                                    <?php foreach ($artists as $artist): ?>
                                        <option value="<?= htmlspecialchars($artist['id']) ?>"><?= htmlspecialchars($artist['nameArtist']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Vui lòng chọn một nghệ sĩ.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Mô tả</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Nhập mô tả album"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label text-white">Ảnh bìa <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                            <small class="form-text text-white">Chỉ chấp nhận các định dạng ảnh (JPG, PNG, GIF). Kích thước tối đa: 5MB.</small>
                            <div class="invalid-feedback">Vui lòng chọn ảnh bìa cho album.</div>
                        </div>

                        <div class="text-center mt-4 d-flex justify-content-between">
                            <a href="/webnghenhac/album" class="btn btn-danger"> <i class="fas fa-arrow-left me-1"></i> Hủy
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Lưu Album
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Enable Bootstrap's form validation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
</body>
</html>