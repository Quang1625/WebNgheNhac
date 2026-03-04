<?php
require_once 'app/models/AlbumModel.php';
require_once 'app/models/ArtistModel.php';
require_once 'app/models/SongModel.php';
require_once __DIR__ . '/../helpers/SessionHelper.php';
class AlbumController {
    private $albumModel;
    private $artistModel;
    private $songModel;
    public function __construct($db) {
        $this->albumModel = new AlbumModel($db);
        $this->artistModel = new ArtistModel($db);
        $this->songModel = new SongModel($db);
    }

    public function list() {
        $albums = $this->albumModel->getAllAlbums();
        require_once 'app/views/album/list.php';
    }

    public function index() {
        $this->list();
    }

    private function isAdmin() {
        return SessionHelper::isAdmin();
        }
    public function create() {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
            }
        $artists = $this->artistModel->getAllArtists();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nameAlbum = trim($_POST['nameAlbum']);
                $description = trim($_POST['description']);
                $artist_id = $_POST['artist_id'];
                
                if (empty($nameAlbum) || empty($artist_id)) {
                    throw new Exception("Vui lòng điền đầy đủ thông tin bắt buộc");
                }

                // Xử lý upload ảnh
                $imagePath = null;
                if (!empty($_FILES['image']['name'])) {
                    $uploadDir = __DIR__ . "/../../assets/uploads/albums/";
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    
                    $imageExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $imageName = uniqid('album_') . '.' . $imageExt;
                    $imagePath = "assets/uploads/albums/" . $imageName;
                    
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                        throw new Exception("Không thể tải lên ảnh bìa");
                    }
                } else {
                    throw new Exception("Ảnh bìa là bắt buộc");
                }

                if ($this->albumModel->createAlbum($nameAlbum, $imagePath, $description, $artist_id)) {
                    $_SESSION['success'] = "Thêm album thành công!";
                    header('Location:  /webNgheNhac/album');
                    exit;
                } else {
                    throw new Exception("Không thể thêm album vào database");
                }
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location: /webNgheNhac/album');
                exit;
            }
        }
        
        require_once 'app/views/album/create.php';
    }

    
    public function edit($id) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
            }
        $album = $this->albumModel->getAlbumById($id);
        $artists = $this->artistModel->getAllArtists();

        if (!$album) {
            $_SESSION['error'] = "Album không tồn tại.";
            header('Location: /album/list');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nameAlbum = trim($_POST['nameAlbum']);
                $description = trim($_POST['description']);
                $artist_id = $_POST['artist_id'];
                
                $imagePath = $album['image']; // Giữ ảnh cũ
                if (!empty($_FILES['image']['name'])) {
                    $uploadDir = __DIR__ . "/../../assets/uploads/albums/";
                    $imageExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $imageName = uniqid('album_') . '.' . $imageExt;
                    $newImagePath = "assets/uploads/albums/" . $imageName;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
                        $imagePath = $newImagePath; // Cập nhật ảnh mới
                    } else {
                        throw new Exception("Không thể tải lên ảnh bìa mới");
                    }
                }
                
                if ($this->albumModel->updateAlbum($id, $nameAlbum, $imagePath, $description, $artist_id)) {
                    $_SESSION['success'] = "Cập nhật album thành công!";
                    header('Location: /webnghenhac/album');
                    exit;
                } else {
                    throw new Exception("Cập nhật album thất bại");
                }
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }
        
        require_once 'app/views/album/edit.php';
    }

    public function delete($id) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
            }
        if (!$this->albumModel->getAlbumById($id)) {
            $_SESSION['error'] = "Album không tồn tại.";
            header('Location: /webnghenhac/album');
            exit;
        }

        if ($this->albumModel->deleteAlbum($id)) {
            $_SESSION['success'] = "Album đã được xóa.";
        } else {
            $_SESSION['error'] = "Xóa album thất bại.";
        }
        header('Location: /webnghenhac/album');
        exit;
    }

    public function show($id) {
        $album = $this->albumModel->getAlbumById($id);
        if (!$album) {
            $_SESSION['error'] = "Album không tồn tại.";
            header('Location: /webnghenhac/album/list');
            exit;
        }
        
        // Lấy danh sách bài hát thuộc album - use $this->songModel instead of $songModel
        $songs = $this->songModel->getSongsByAlbum($id);
        
        require_once 'app/views/album/show.php';
    }


}