
<?php
require_once __DIR__ . '/../../helpers/SessionHelper.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Nghe Nhạc</title>
    <link rel="icon" href="/webnghenhac/app/assets/uploads/image/logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/webnghenhac/app/assets/uploads/css/style.css">
    <link rel="stylesheet" href="/webnghenhac/assets/uploads/css/shares/header.css">
   
    <style>
    .sidebar-menu .nav-item .menu-item.active-menu-item {
        background-color: rgb(28, 58, 167);
        color: white;
    }
</style>

</head>
<body>
    <div class="container-fluid d-flex p-0">
        <!-- Sidebar -->
        <div class="sidebar-menu">
        <div class="logo-container text-center mb-3">
            <a href="/webnghenhac/song">
                <img src="/webnghenhac/app/assets/uploads/image/logo.png" alt="Logo" class="sidebar-logo">
            </a>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="menu-item" href="/webnghenhac/song"><img src="/webnghenhac/app/assets/uploads/image/explore.png"> Khám phá</a></li>
            <li class="nav-item"><a class="menu-item" href="/webnghenhac/song/library"><img src="/webnghenhac/app/assets/uploads/image/library.png"> Thư viện</a></li>
            <hr class="menu-divider">
            <li class="nav-item"><a class="menu-item" href="/webnghenhac/history"><img src="/webnghenhac/app/assets/uploads/image/history.png"> Nghe gần đây</a></li>
            <li class="nav-item"><a class="menu-item" href="/webnghenhac/favorite"><img src="/webnghenhac/app/assets/uploads/image/favorite.png"> Yêu thích</a></li>
            <li class="nav-item"><a class="menu-item" href="/webnghenhac/album"><img src="/webnghenhac/app/assets/uploads/image/album.png"> Album</a></li>
            <?php if (SessionHelper::isAdmin()): ?>
            <li class="nav-item"><a class="menu-item" href="/webnghenhac/artist"><img src="/webnghenhac/app/assets/uploads/image/artist.png"> Nghệ Sĩ</a></li>
            <?php endif; ?>
        </ul>
        </div>
       
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header Bar -->
            <div class="header-bar d-flex justify-content-between align-items-center p-3">
                <div class="search-container">
                    <form action="/webnghenhac/song/search_results" method="get" class="search-form">
                        <input type="text" name="q" class="search-input form-control" 
                               placeholder="🔍 Tìm kiếm bài hát, nghệ sĩ"
                               value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                        <button type="submit" class="btn btn-primary search-btn">
                            <span class="d-none d-sm-inline">🔍</span>
                            <span class="d-inline d-sm-none">🔍</span>
                        </button>
                    </form>
                </div>

                <div class="auth-buttons">
                    <?php if (isset($_SESSION['username']) && !empty($_SESSION['username'])): ?>
                        <div class="d-flex align-items-center">
                            <div class="user-dropdown">
                                <div class="d-flex align-items-center">
                                <span class="text-white me-3">
                            <img src="/webnghenhac/app/assets/uploads/image/hi.png" alt="User Icon"
                                 style="width: 20px; height: 20px; margin-right: 5px;">
                            Xin chào, <?= htmlspecialchars($_SESSION['username']) ?>
                        </span>
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                                    </div>
                                </div>
                                <div class="user-dropdown-content">
                                <a href="/webnghenhac/profile" class="dropdown-item">
                                    <img src="/webnghenhac/app/assets/uploads/image/user-account.png" alt="Hồ sơ"
                                        style="width: 20px; height: 20px; margin-right: 5px;"> Hồ sơ
                                </a>
                        <a href="/webnghenhac/settings" class="dropdown-item">
                            <img src="/webnghenhac/app/assets/uploads/image/setting.png" alt="Cài đặt"
                                 style="width: 20px; height: 20px; margin-right: 5px;"> Cài đặt
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="/webnghenhac/account/logout" class="dropdown-item text-danger">
                            <img src="/webnghenhac/app/assets/uploads/image/logout.png" alt="Đăng xuất"
                                 style="width: 20px; height: 20px; margin-right: 5px;"> Đăng xuất
                        </a>
                    </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="d-flex">
                            <a href="/webnghenhac/account/login" class="btn btn-primary" style="margin-right: 1em;">
                                <img src="/webnghenhac/app/assets/uploads/image/login.png" alt="Đăng nhập" style="width: 1.2em; height: 1.2em; vertical-align: middle; margin-right: 0.5em;"> Đăng nhập
                            </a>
                            <a href="/webnghenhac/account/register" class="btn btn-primary">
                                <img src="/webnghenhac/app/assets/uploads/image/register.png" alt="Đăng ký" style="width: 1.2em; height: 1.2em; vertical-align: middle; margin-right: 0.5em;"> Đăng ký
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Debug session
        console.log("Session data:", <?= json_encode($_SESSION) ?>);
        
        // Xử lý dropdown trên mobile
        document.querySelector('.user-avatar')?.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.stopPropagation();
                const dropdown = this.closest('.user-dropdown').querySelector('.user-dropdown-content');
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            }
        });
        
        // Đóng dropdown khi click bên ngoài
        document.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                document.querySelectorAll('.user-dropdown-content').forEach(dropdown => {
                    dropdown.style.display = 'none';
                });
            }
        });

        // Xử lý sự kiện tìm kiếm khi nhấn Enter
        document.querySelector('.search-input')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.sidebar-menu .nav-item .menu-item');

    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Loại bỏ class 'active-menu-item' khỏi tất cả các menu item
            menuItems.forEach(otherItem => {
                otherItem.classList.remove('active-menu-item');
            });

            // Thêm class 'active-menu-item' vào menu item vừa được click
            this.classList.add('active-menu-item');

            // Ngăn chặn hành vi mặc định của thẻ a (nếu bạn muốn xử lý việc chuyển trang bằng JS)
            // e.preventDefault();

            // Nếu bạn muốn chuyển trang sau khi thêm class, bạn có thể bỏ dòng e.preventDefault()
            // hoặc thực hiện window.location.href = this.getAttribute('href');
        });
    });

    // (Tùy chọn) Nếu bạn muốn menu hiện tại được active khi tải trang:
    const currentPath = window.location.pathname;
    menuItems.forEach(item => {
        if (item.getAttribute('href') === currentPath) {
            item.classList.add('active-menu-item');
        }
    });
});
    </script>
</body>
</html>