<?php
require_once '../models/MusicbackgroundModel.php';

class MusicbackgroundController {
    private $model;

    public function __construct($db) {
        $this->model = new MusicbackgroundModel($db);
    }

    public function index() {
        $backgrounds = $this->model->getAllMusicBackgrounds();
        require_once '../views/musicbackground/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nameMusic_bg = $_POST['nameMusic_bg'];
            $description = $_POST['description'];
            
            if ($this->model->createMusicBackground($nameMusic_bg, $description)) {
                header('Location: /musicbackgrounds');
                exit;
            } else {
                $error = "Failed to create music background";
                require_once '../views/musicbackground/create.php';
            }
        } else {
            require_once '../views/musicbackground/create.php';
        }
    }

    public function edit($id) {
        $background = $this->model->getMusicBackgroundById($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nameMusic_bg = $_POST['nameMusic_bg'];
            $description = $_POST['description'];
            
            if ($this->model->updateMusicBackground($id, $nameMusic_bg, $description)) {
                header('Location: /musicbackgrounds');
                exit;
            } else {
                $error = "Failed to update music background";
                require_once '../views/musicbackground/edit.php';
            }
        } else {
            require_once '../views/musicbackground/edit.php';
        }
    }

    public function delete($id) {
        if ($this->model->deleteMusicBackground($id)) {
            header('Location: /musicbackgrounds');
            exit;
        } else {
            $error = "Failed to delete music background";
            require_once '../views/musicbackground/index.php';
        }
    }

    public function show($id) {
        $background = $this->model->getMusicBackgroundById($id);
        require_once '../views/musicbackground/show.php';
    }
}
?>