<?php include 'app/views/shares/header.php'; ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-primary">Danh sách Nghệ Sĩ</h1>
        <a href="/webNgheNhac/artist/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Thêm Nghệ Sĩ
        </a>
    </div>
    
    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($artists)): ?>
                <?php foreach ($artists as $artist): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($artist['id']); ?></td>
                        <td>
                        <img src="/webnghenhac/public/uploads/artist/<?= htmlspecialchars($artist['image']) ?>" 
                                 alt="<?php echo htmlspecialchars($artist['nameArtist']); ?>" 
                                 class="img-thumbnail" 
                                 style="max-width: 80px; max-height: 80px; object-fit: cover;">
                        </td>
                        <td><?php echo htmlspecialchars($artist['nameArtist']); ?></td>
                        <td>
                            <a href="/webnghenhac/artist/show/<?php echo $artist['id']; ?>" class="btn btn-info btn-sm">Xem</a>
                            <a href="/webnghenhac/artist/edit/<?php echo $artist['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <form action="/webnghenhac/artist/delete/<?php echo $artist['id']; ?>" method="POST" style="display: inline;">
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa nghệ sĩ này?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Không có nghệ sĩ nào để hiển thị.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="/webnghenhac/assets/uploads/css/artist/list.css">