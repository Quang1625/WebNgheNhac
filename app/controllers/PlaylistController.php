<?php
require_once 'app/models/PlaylistModel.php';
require_once 'app/models/SongModel.php';

class PlaylistController {
    private $playlistModel;
    private $songModel;

  public function __construct($db) {
    $this->playlistModel = new PlaylistModel($db);
    $this->songModel = new SongModel($db);
}


    public function index() {
        $playlists = $this->playlistModel->getAllPlaylists();
        include 'app/views/playlist/list.php';
    }

    public function show($id) {
    // Lấy playlist từ model
    $playlist = $this->playlistModel->getPlaylistById($id);

    // Kiểm tra xem playlist có tồn tại hay không
    if (!$playlist) {
        // Nếu playlist không tồn tại, hiển thị thông báo lỗi
        echo 'Playlist không tồn tại hoặc đã bị xóa.';
        exit;
    }

    // Nếu playlist tồn tại, tiếp tục xử lý (hiển thị chi tiết playlist, bài hát...)
    $songs = $this->playlistModel->getSongsByPlaylistId($id);
    include 'app/views/playlist/show.php';
}



    public function create() {
        $songs = $this->songModel->getAllSongs();
        include 'app/views/playlist/add.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
            $namePlayList = $_POST['namePlay_list'] ?? ''; 
            $accountId = $_SESSION['user_id'] ?? null;

            if (empty($namePlayList) || !$accountId) {
                $_SESSION['error'] = "Invalid data provided!";
                header('Location: /webnghenhac/playlist/create');
                exit;
            }

            $playlistId = $this->playlistModel->createPlaylist([
                'namePlay_list' => $namePlayList,
                'account_id' => $accountId
            ]);

            // Add songs to playlist if selected
            if (!empty($_POST['songs']) && $playlistId) {
                foreach ($_POST['songs'] as $songId) {
                    $this->playlistModel->addSongToPlaylist($playlistId, $songId);
                }
            }

            header('Location: /webnghenhac/playlist');
            exit;
        }
    }

    public function edit($id) {
        $playlist = $this->playlistModel->getPlaylistById($id);
        if (!$playlist) {
            header('HTTP/1.0 404 Not Found');
            include 'app/views/errors/404.php';
            exit;
        }

        $songs = $this->songModel->getAllSongs();
        $selectedSongs = $this->playlistModel->getSongsByPlaylistId($id);
        include 'app/views/playlist/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $namePlayList = $_POST['namePlay_list'] ?? ''; 

            if (empty($namePlayList)) {
                $_SESSION['error'] = "Playlist name cannot be empty!";
                header("Location: /webnghenhac/playlist/edit/$id");
                exit;
            }

            $this->playlistModel->updatePlaylist($id, ['namePlay_list' => $namePlayList]);

            // Update playlist songs
            $this->playlistModel->clearPlaylistSongs($id);
            if (!empty($_POST['songs'])) {
                foreach ($_POST['songs'] as $songId) {
                    $this->playlistModel->addSongToPlaylist($id, $songId);
                }
            }

            header('Location: /webnghenhac/playlist');
            exit;
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $this->playlistModel->deletePlaylist($id);
            header('Location: /webnghenhac/playlist');
            exit;
        }
    }

    public function details($id) {
        // Lấy playlist theo ID
        $playlist = $this->playlistModel->getPlaylistById($id);
        if (!$playlist) {
            header('HTTP/1.0 404 Not Found');
            include 'app/views/errors/404.php';
            exit;
        }

        // Lấy tất cả bài hát trong playlist
        $songs = $this->playlistModel->getSongsByPlaylistId($id);

        // Hiển thị view với thông tin playlist và bài hát
        include 'app/views/playlist/playlist-details.php';
    }
}
?>
