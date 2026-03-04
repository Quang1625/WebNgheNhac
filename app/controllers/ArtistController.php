<?php
require_once 'app/models/ArtistModel.php';

class ArtistController {
    private $model;

    public function __construct($db) {
        $this->model = new ArtistModel($db);
    }

    public function index() {
        $artists = $this->model->getAllArtists();
        require_once 'app/views/artist/list.php'; // Đường dẫn đến view danh sách nghệ sĩ
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nameArtist = $_POST['nameArtist'];
            $image = $this->handleImageUpload();
            
            if ($this->model->createArtist($nameArtist, $image)) {
                header('Location: /webNgheNhac/artist'); // Đảm bảo đường dẫn này đúng
                exit;
            } else {
                $error = "Failed to create artist";
                require_once 'app/views/artist/create.php'; // Đường dẫn đến view tạo nghệ sĩ
            }
        } else {
            require_once 'app/views/artist/create.php'; // Đường dẫn đến view tạo nghệ sĩ
        }
    }

    public function edit($id) {
        $artist = $this->model->getArtistById($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nameArtist = $_POST['nameArtist'];
            $image = $this->handleImageUpload();
            $currentImage = $_POST['current_image'] ?? null;
            
            // Sử dụng hình ảnh hiện tại nếu không có hình ảnh mới được tải lên
            $imageToSave = $image ?: $currentImage;
            
            if ($this->model->updateArtist($id, $nameArtist, $imageToSave)) {
                // Xóa hình ảnh cũ nếu đã thay thế
                if ($image && $currentImage) {
                    $this->deleteImageFile($currentImage);
                }
                header('Location: /webNgheNhac/artist'); // Đảm bảo đường dẫn này đúng
                exit;
            } else {
                $error = "Failed to update artist";
                require_once 'app/views/artist/edit.php'; // Đường dẫn đến view chỉnh sửa nghệ sĩ
            }
        } else {
            require_once 'app/views/artist/edit.php'; // Đường dẫn đến view chỉnh sửa nghệ sĩ
        }
    }

    public function delete($id) {
        $artist = $this->model->getArtistById($id);
        
        if ($this->model->deleteArtist($id)) {
            // Xóa hình ảnh liên quan
            if ($artist['image']) {
                $this->deleteImageFile($artist['image']);
            }
            header('Location: /webnghenhac/artist'); // Đảm bảo đường dẫn này đúng
            exit;
        } else {
            $error = "Failed to delete artist";
            header('Location: /webnghenhac/artist');// Đường dẫn đến view danh sách nghệ sĩ
        }
    }

    public function show($id) {
        $artist = $this->model->getArtistById($id);
        require_once 'app/views/artist/show.php'; 
    }

    private function handleImageUpload() {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'public/uploads/artist/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = uniqid() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                return $filename;
            }
        }
        return null;
    }

    private function deleteImageFile($filename) {
        $filePath = 'public/uploads/artist/' . $filename;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
?>