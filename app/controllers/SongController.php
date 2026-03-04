<?php
require_once __DIR__ . '/../models/SongModel.php';
require_once __DIR__ . '/../models/AlbumModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/ArtistModel.php';
require_once __DIR__ . '/../models/MusicbackgroundModel.php';
require_once __DIR__ . '/../models/ListeningHistoryModel.php';
require_once __DIR__ . '/../models/AccountModel.php';
require_once __DIR__ . '/../models/PlaylistModel.php';
require_once __DIR__ . '/../helpers/SessionHelper.php';

class SongController {
    private $songModel;
    private $albumModel;
    private $categoryModel;
    private $artistModel;
    private $musicbackgroundModel;
    private $listeninghistoryModel;
    private $accountModel;
    private $playlistModel;

    public function __construct($db) {
        $this->songModel = new SongModel($db);
        $this->albumModel = new AlbumModel($db);
        $this->categoryModel = new CategoryModel($db);
        $this->artistModel = new ArtistModel($db);
        $this->musicbackgroundModel = new MusicbackgroundModel($db);
        $this->listeninghistoryModel = new ListeningHistoryModel($db);
        $this->accountModel = new AccountModel($db);
        $this->playlistModel = new PlaylistModel();
    }

    public function index() {
        $songCount = $this->songModel->countSongs();
        error_log("Total songs in database: " . $songCount);

        $songs = $this->songModel->getAllSongs();
        $topSongs = $this->songModel->getLatestSongs(4); // Lấy 4 bài hát mới nhất
        require_once 'app/views/song/list.php';
    }

    public function all() {
        $songs = $this->songModel->getAllSongs();
        require_once 'app/views/song/all.php'; // Đảm bảo file view này tồn tại
    }

    public function release() {
        // Lấy tất cả các bài hát và sắp xếp theo ngày phát hành (mới nhất trước)
        $newSongs = $this->songModel->getAllSongsOrderByReleaseDate('DESC');

        // Truyền dữ liệu bài hát mới phát hành vào view
        require_once 'app/views/song/release.php';
    }

    /**
     * Lấy và hiển thị các bài hát thịnh hành.
     */
    public function trending() {
        $trendingSongs = $this->songModel->getTrendingSongs(10); // Lấy 10 bài hát thịnh hành (có thể điều chỉnh số lượng)
        require_once 'app/views/song/trending.php'; // Tạo file view 'trending.php' để hiển thị
    }


    private function isAdmin() {
        return SessionHelper::isAdmin();
    }

    public function create() {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        $albums = $this->albumModel->getAllAlbums();
        $categories = $this->categoryModel->getAllCategories();
        $backgrounds = $this->musicbackgroundModel->getAllMusicBackgrounds();
        $artists = $this->artistModel->getAllArtists();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validate required fields
                $requiredFields = ['nameSong', 'category', 'background', 'artist'];
                foreach ($requiredFields as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("Vui lòng điền đầy đủ các trường bắt buộc");
                    }
                }

                // Set up upload directories
                $uploadDir = "assets/uploads/";
                $songDir = $uploadDir . "songs/";
                $coverDir = $uploadDir . "covers/";

                if (!file_exists($songDir)) mkdir($songDir, 0755, true);
                if (!file_exists($coverDir)) mkdir($coverDir, 0755, true);

                // Process audio file
                $audioData = null;
                if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
                    $audioExt = pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION);
                    $audioName = uniqid('song_') . '.' . $audioExt;
                    $audioData = $songDir . $audioName;

                    if (!move_uploaded_file($_FILES['audio_file']['tmp_name'], $audioData)) {
                        throw new Exception("Không thể tải lên file nhạc");
                    }
                } else {
                    throw new Exception("File nhạc là bắt buộc");
                }

                // Process cover image
                $imagePath = null;
                if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                    $imageExt = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
                    $imageName = uniqid('cover_') . '.' . $imageExt;
                    $imagePath = $coverDir . $imageName;

                    if (!move_uploaded_file($_FILES['cover_image']['tmp_name'], $imagePath)) {
                        throw new Exception("Không thể tải lên ảnh bìa");
                    }
                }

                $data = [
                    'nameSong' => $_POST['nameSong'],
                    'audio_data' => $audioData,
                    'image' => $imagePath,
                    'description' => $_POST['description'] ?? '',
                    'artist_id' => $_POST['artist'],
                    'musicbackground_id' => $_POST['background'],
                    'album_id' => !empty($_POST['album']) ? $_POST['album'] : null,
                    'category_id' => $_POST['category'],
                    'release_date' => $_POST['release_date'] // Thêm ngày phát hành
                ];

                if (!$this->songModel->createSong($data)) {
                    // Clean up uploaded files if failed
                    if ($audioData && file_exists($audioData)) unlink($audioData);
                    if ($imagePath && file_exists($imagePath)) unlink($imagePath);
                    throw new Exception("Không thể lưu bài hát vào database");
                }

                $_SESSION['success'] = "Thêm bài hát thành công!";
                header('Location: /webnghenhac/song');
                exit;

            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                header('Location: /webnghenhac/song');
                exit;
            }
        }

        require_once 'app/views/song/create.php';
    }


    public function play($id) {
        $song = $this->songModel->getSongById($id);

        if (!$song) {
            $_SESSION['error'] = "Bài hát không tồn tại";
            header('Location: /webnghenhac/song');
            exit;
        }

        if (isset($_SESSION['account_id'])) {
            $this->listeninghistoryModel->addHistory($_SESSION['account_id'], $id);
        }

        if (!file_exists($song['audio_data'])) {
            $_SESSION['error'] = "File nhạc không tồn tại trên server";
            header('Location: /webnghenhac/song');
            exit;
        }

        $relatedSongs = $this->songModel->getSongsByCategory($song['category_id']);
        $comments = $this->songModel->getComments($id);
        $lyrics = $this->songModel->getLyricsBySongId($id);

        error_log("Lyrics data for song $id: " . print_r($lyrics, true));

        require_once 'app/views/song/play.php';
    }


    public function stream($id) {
        $song = $this->songModel->getSongById($id);

        if (!$song || !file_exists($song['audio_data'])) {
            header('HTTP/1.0 404 Not Found');
            exit;
        }

        $filePath = $song['audio_data'];
        $fileSize = filesize($filePath);
        $fileInfo = pathinfo($filePath);
        $extension = strtolower($fileInfo['extension']);

        $mimeTypes = [
            'mp3' => 'audio/mpeg',
            'ogg' => 'audio/ogg',
            'wav' => 'audio/wav'
        ];

        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';

        header("Content-Type: $contentType");
        header("Content-Length: $fileSize");
        header("Accept-Ranges: bytes");

        if (isset($_SERVER['HTTP_RANGE'])) {
            $range = $_SERVER['HTTP_RANGE'];
            $range = str_replace('bytes=', '', $range);
            list($rangeStart, $rangeEnd) = explode('-', $range);

            if (!$rangeEnd) {
                $rangeEnd = $fileSize - 1;
            }

            $length = $rangeEnd - $rangeStart + 1;

            header("HTTP/1.1 206 Partial Content");
            header("Content-Length: $length");
            header("Content-Range: bytes $rangeStart-$rangeEnd/$fileSize");

            $file = fopen($filePath, 'r');
            fseek($file, $rangeStart);
            echo fread($file, $length);
            fclose($file);
        } else {
            readfile($filePath);
        }
        exit;
    }


    public function edit($id) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        $song = $this->songModel->getSongById($id);
        if (!$song) {
            echo "Bài hát không tồn tại.";
            return;
        }

        $albums = $this->albumModel->getAllAlbums();
        $categories = $this->categoryModel->getAllCategories();
        $artists = $this->artistModel->getAllArtists();
        $backgrounds = $this->musicbackgroundModel->getAllMusicBackgrounds();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy dữ liệu từ $_POST
            $nameSong = $_POST['nameSong'] ?? '';
            $description = $_POST['description'] ?? '';
            $artist_id = $_POST['artist'] ?? null;  // Lấy artist_id từ form
            $musicbackground_id = $_POST['musicbackground_id'] ?? null;
            $album_id = $_POST['album_id'] ?? null;
            $category_id = $_POST['category_id'] ?? null;

            // Kiểm tra xem artist_id có hợp lệ không
            if (is_null($artist_id)) {
                $error = "Thiếu thông tin: artist_id";
                require_once 'app/views/song/edit.php';
                return;
            }

            // Kiểm tra và xử lý file audio
            $audio_data = $song['audio_data'];  // Giữ lại giá trị cũ mặc định
            if (isset($_FILES['audio_data']) && $_FILES['audio_data']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "app/assets/uploads/";
                $audio_target_file = $target_dir . basename($_FILES["audio_data"]["name"]);
                move_uploaded_file($_FILES["audio_data"]["tmp_name"], $audio_target_file);
                $audio_data = $audio_target_file;
            }

            // Kiểm tra và xử lý file hình ảnh
            $image = $song['image'];  // Giữ lại giá trị cũ mặc định
            if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "app/assets/uploads/";
                $image_target_file = $target_dir . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $image_target_file);
                $image = basename($_FILES["image"]["name"]);  // Chỉ lưu tên file
            }

            // Cập nhật bài hát
            try {
                if ($this->songModel->updateSong($id, [
                    'nameSong' => $nameSong,
                    'audio_data' => $audio_data,
                    'image' => $image,
                    'description' => $description,
                    'artist_id' => $artist_id,
                    'musicbackground_id' => $musicbackground_id,
                    'album_id' => $album_id,
                    'category_id' => $category_id,
                    'release_date' => $_POST['release_date']
                ])) {
                    header('Location: /songs');
                    exit;
                } else {
                    $error = "Không thể cập nhật bài hát.";
                }
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            }

            require_once 'app/views/song/edit.php';
        } else {
            require_once 'app/views/song/edit.php';
        }
    }

    public function delete($id) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        if ($this->songModel->deleteSong($id)) {
            header('Location: /songs');
            exit;
        } else {
            $error = "Failed to delete song";
            require_once 'app/views/song/index.php';
        }
    }

    public function show($id) {
        $song = $this->songModel->getSongById($id);
        require_once 'app/views/song/show.php';
    }

    public function playlist($id) {
    $playlist = $this->playlistModel->getPlaylistById($id);
    if (!$playlist) {
        include 'app/views/404.php';
        exit;
    }

    $songs = $this->playlistModel->getSongsByPlaylistId($id);
    include 'app/views/playlist/detail.php'; // View hiển thị
}


    public function save($id = null) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        $artists = $this->artistModel->getAllArtists();
        $albums = $this->albumModel->getAllAlbums();
        $categories = $this->categoryModel->getAllCategories();
        $backgrounds = $this->musicbackgroundModel->getAllMusicBackgrounds();
        $existingSong = $id ? $this->songModel->getSongById($id) : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validate required fields
                $requiredFields = ['nameSong', 'category', 'background', 'artist', 'release_date']; // Thêm 'artist' vào danh sách bắt buộc
                foreach ($requiredFields as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("Vui lòng điền đầy đủ các trường bắt buộc");
                    }
                }

                // Set up upload directories
                $uploadDir = "assets/uploads/";
                $songDir = $uploadDir . "songs/";
                $coverDir = $uploadDir . "covers/";

                if (!file_exists($songDir)) mkdir($songDir, 0755, true);
                if (!file_exists($coverDir)) mkdir($coverDir, 0755, true);

                // Process audio file
                $audioData = $existingSong['audio_data'] ?? null;
                if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
                    $audioExt = pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION);
                    $audioName = uniqid('song_') . '.' . $audioExt;
                    $newaudioData = $songDir . $audioName;

                    if (!move_uploaded_file($_FILES['audio_file']['tmp_name'], $newaudioData)) {
                        throw new Exception("Không thể tải lên file nhạc");
                    }

                    // Delete old audio file if exists
                    if ($audioData && file_exists($audioData) && $audioData !== $newaudioData) {
                        unlink($audioData);
                    }
                    $audioData = $newaudioData;
                } elseif (!$id) {
                    throw new Exception("File nhạc là bắt buộc");
                }

                // Process cover image
                $imagePath = $existingSong['image'] ?? null;
                if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                    $imageExt = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
                    $imageName = uniqid('cover_') . '.' . $imageExt;
                    $newImagePath = $coverDir . $imageName;

                    if (!move_uploaded_file($_FILES['cover_image']['tmp_name'], $newImagePath)) {
                        throw new Exception("Không thể tải lên ảnh bìa");
                    }

                    // Delete old image if exists
                    if ($imagePath && file_exists($imagePath) && $imagePath !== $newImagePath) {
                        unlink($imagePath);
                    }
                    $imagePath = $newImagePath;
                }

                // Collect data for database
                $data = [
                    'nameSong' => $_POST['nameSong'],
                    'audio_data' => $audioData,
                    'image' => $imagePath,
                    'description' => $_POST['description'] ?? '',
                    'artist_id' => $_POST['artist'],
                    'musicbackground_id' => $_POST['background'],
                    'album_id' => !empty($_POST['album']) ? $_POST['album'] : null,
                    'category_id' => $_POST['category'],
                    'release_date' => $_POST['release_date'] // Lấy giá trị ngày phát hành từ form
                ];

                if ($id) {
                    // Update existing song
                    if (!$this->songModel->updateSong($id, $data)) {
                        throw new Exception("Không thể cập nhật bài hát");
                    }
                    $message = "Cập nhật bài hát thành công!";
                } else {
                    // Create new song
                    if (!$this->songModel->createSong($data)) {
                        // Clean up uploaded files if failed
                        if ($audioData && file_exists($audioData)) unlink($audioData);
                        if ($imagePath && file_exists($imagePath)) unlink($imagePath);
                        throw new Exception("Không thể tạo bài hát mới");
                    }
                    $message = "Thêm bài hát thành công!";
                }

                $_SESSION['success'] = $message;
                header('Location: /WebNgheNhac/song');
                exit;

            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                $redirectUrl = $id ? "/song/edit/$id" : "/song/create";
                header("Location: $redirectUrl");
                exit;
            }
        }

        // Nếu không phải là POST request (hiển thị form), truyền dữ liệu cần thiết cho view
        $this->view('song/create', [
            'artists' => $artists,
            'albums' => $albums,
            'categories' => $categories,
            'backgrounds' => $backgrounds,
            'song' => $existingSong ?? [] // Truyền thông tin bài hát nếu đang chỉnh sửa
        ]);

        // For GET request, show appropriate form
        if ($id) {
            $song = $this->songModel->getSongById($id);
            require_once 'app/views/song/edit.php';
        } else {
            require_once 'app/views/song/create.php';
        }
    }

    public function searchResults() {
        // Lấy từ khóa tìm kiếm
        $searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';

        // Nếu không có từ khóa, chuyển hướng về trang chủ
        if (empty($searchTerm)) {
            header('Location: /webnghenhac/song/search_results');
            exit;
        }

        // Thực hiện tìm kiếm
        $results = [
            'songs' => $this->songModel->searchSongs($searchTerm),
            'artists' => $this->artistModel->searchArtists($searchTerm),
            'categories' => $this->categoryModel->searchCategories($searchTerm),
            'backgrounds' => $this->musicbackgroundModel->searchMusicBackgrounds($searchTerm)
        ];

        // Hiển thị view
        require_once 'app/views/song/search_results.php';
    }

    public function toggleLike($songId) {
        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        $result = $this->songModel->toggleLike($_SESSION['account_id'], $songId);
        echo json_encode(['success' => true, ...$result]);
    }

    public function addComment() {
        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            return;
        }

        if (empty($_POST['content']) || empty($_POST['song_id'])) {
            echo json_encode(['success' => false, 'message' => 'Nội dung không được để trống']);
            return;
        }

        $commentId = $this->songModel->addComment($_SESSION['account_id'], $_POST['song_id'], $_POST['content']);

        // Lấy thông tin user để hiển thị
        $user = $this->accountModel->getUserById($_SESSION['account_id']);

        echo json_encode([
            'success' => true,
            'content' => $_POST['content'],
            'username' => $user['username'],

        ]);
    }

    public function deleteComment($id) {
        header('Content-Type: application/json');

        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
            exit;
        }

        $comment = $this->songModel->getCommentById($id);

        if (!$comment) {
            echo json_encode(['success' => false, 'message' => 'Bình luận không tồn tại']);
            exit;
        }

        // Kiểm tra quyền xóa (chỉ user tạo comment hoặc admin mới được xóa)<--&& !$this->isAdmin()-->
        if ($comment['account_id'] != $_SESSION['account_id']) {
            echo json_encode(['success' => false, 'message' => 'Không có quyền xóa']);
            exit;
        }

        if ($this->songModel->deleteComment($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa bình luận']);
        }
        exit;
    }

    //library
    public function library() {
        if (!isset($_SESSION['account_id'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để xem thư viện của bạn!";
            header('Location: /webnghenhac/account/login');
            exit;
        }

        // Lấy hoặc tạo danh sách phát mặc định của người dùng
        $playlist = $this->playlistModel->getUserDefaultPlaylist($_SESSION['account_id']);
        if (!$playlist) {
            $playlistId = $this->playlistModel->createPlaylist([
                'namePlay_list' => 'Thư viện của tôi',
                'account_id' => $_SESSION['account_id']
            ]);
            $playlist = $this->playlistModel->getPlaylistById($playlistId);
        }

        // Lấy danh sách bài hát trong danh sách phát
        $songs = $this->playlistModel->getSongsByPlaylistId($playlist->id);
        require_once 'app/views/song/Library.php';
    }

    public function addToLibrary($songId) {

        header('Content-Type: application/json');

        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            exit;
        }

        try {
            // Lấy hoặc tạo danh sách phát mặc định của người dùng
            $playlist = $this->playlistModel->getUserDefaultPlaylist($_SESSION['account_id']);
            if (!$playlist) {
                $playlistId = $this->playlistModel->createPlaylist([
                    'namePlay_list' => 'Thư viện của tôi',
                    'account_id' => $_SESSION['account_id']
                ]);
                $playlist = $this->playlistModel->getPlaylistById($playlistId);
            }

            // Kiểm tra xem bài hát đã có trong danh sách phát chưa
            $existingSongs = $this->playlistModel->getSongsByPlaylistId($playlist->id);
            foreach ($existingSongs as $song) {
                if ($song->id == $songId) {
                    echo json_encode(['success' => false, 'message' => 'Bài hát đã có trong thư viện']);
                    exit;
                }
            }

            // Thêm bài hát vào danh sách phát
            $this->playlistModel->addSongToPlaylist($playlist->id, $songId);
            echo json_encode(['success' => true, 'message' => 'Đã thêm bài hát vào thư viện']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function removeFromLibrary($songId) {
        header('Content-Type: application/json');

        if (!isset($_SESSION['account_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            exit;
        }

        try {
            // Lấy danh sách phát mặc định của người dùng
            $playlist = $this->playlistModel->getUserDefaultPlaylist($_SESSION['account_id']);
            if (!$playlist) {
                echo json_encode(['success' => false, 'message' => 'Thư viện không tồn tại']);
                exit;
            }

            // Xóa bài hát khỏi danh sách phát
            $this->playlistModel->removeSongFromPlaylist($playlist->id, $songId);
            echo json_encode(['success' => true, 'message' => 'Đã xóa bài hát khỏi thư viện']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function addLyrics($songId) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        $song = $this->songModel->getSongById($songId);
        if (!$song) {
            $_SESSION['error'] = "Bài hát không tồn tại";
            header('Location: /webnghenhac/song');
            exit;
        }

        $lyrics = $this->songModel->getLyricsBySongId($songId);
        require_once 'app/views/song/lyrics_editor.php';
    }


    public function saveLyrics($songId) {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        header('Content-Type: application/json');

        $song = $this->songModel->getSongById($songId);
        if (!$song) {
            echo json_encode(['success' => false, 'message' => 'Bài hát không tồn tại']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $lyricsData = json_decode(file_get_contents('php://input'), true);

                if (!is_array($lyricsData)) {
                    throw new Exception("Dữ liệu lời bài hát không hợp lệ");
                }

                // Validate data
                $lastTimecode = -1;
                foreach ($lyricsData as $lyric) {
                    if (!isset($lyric['timecode']) || !is_numeric($lyric['timecode']) || $lyric['timecode'] < 0) {
                        throw new Exception("Thời gian không hợp lệ");
                    }
                    if ($lyric['timecode'] <= $lastTimecode) {
                        throw new Exception("Thời gian phải lớn hơn dòng trước");
                    }
                    if (!isset($lyric['text']) || empty(trim($lyric['text']))) {
                        throw new Exception("Lời bài hát không được để trống");
                    }
                    $lastTimecode = $lyric['timecode'];
                }

                if ($this->songModel->saveLyrics($songId, $lyricsData)) {
                    echo json_encode(['success' => true, 'message' => 'Lưu lời bài hát thành công']);
                } else {
                    throw new Exception("Không thể lưu lời bài hát");
                }
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ']);
    }

    /**
     * Phương thức để gọi view và truyền dữ liệu (nếu cần).
     * Đây là một helper function để tránh lặp lại code.
     *
     * @param string $viewPath Đường dẫn đến file view.
     * @param array $data Mảng dữ liệu muốn truyền cho view (tùy chọn).
     */
    private function view(string $viewPath, array $data = []) {
        extract($data); // Giải nén mảng dữ liệu thành các biến
        require_once 'app/views/' . $viewPath . '.php';
    }
}
?>