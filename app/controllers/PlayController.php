<?php
require_once __DIR__ . '/../models/SongModel.php';
require_once __DIR__ . '/../models/PlayModel.php';

class PlayController {
    private $songModel;
    private $playModel;

    public function __construct($db) {
        $this->songModel = new SongModel($db);
        $this->playModel = new PlayModel($db);
    }

    public function play($songId) {
        // Get song details
        $song = $this->songModel->getSongById($songId);
        
        if (!$song) {
            header('HTTP/1.0 404 Not Found');
            echo "Bài hát không tồn tại";
            exit;
        }

        // Record play history
        if (isset($_SESSION['user_id'])) {
            $this->playModel->recordPlay($_SESSION['user_id'], $songId);
        }

        // Get related songs (same category)
        $relatedSongs = $this->songModel->getSongsByCategory($song['category_id']);

        require_once 'app/views/song/play.php';
    }

    public function stream($songId) {
        $song = $this->songModel->getSongById($songId);
        
        if (!$song || !file_exists($song['audio_path'])) {
            header('HTTP/1.0 404 Not Found');
            exit;
        }

        // Set appropriate headers for audio streaming
        $filePath = $song['audio_path'];
        $fileSize = filesize($filePath);
        $fileInfo = pathinfo($filePath);
        $extension = strtolower($fileInfo['extension']);

        // Determine MIME type
        $mimeTypes = [
            'mp3' => 'audio/mpeg',
            'ogg' => 'audio/ogg',
            'wav' => 'audio/wav'
        ];

        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';

        header("Content-Type: $contentType");
        header("Content-Length: $fileSize");
        header("Accept-Ranges: bytes");

        // Handle range requests for seeking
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
}
?>