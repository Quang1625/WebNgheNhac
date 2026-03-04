<?php
require_once '../models/CategoryModel.php';

class CategoryController {
    private $model;

    public function __construct($db) {
        $this->model = new CategoryModel($db);
    }

    public function index() {
        $categories = $this->model->getAllCategories();
        require_once '../views/category/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            
            if ($this->model->createCategory($name, $description)) {
                header('Location: /categories');
                exit;
            } else {
                $error = "Failed to create category";
                require_once '../views/category/create.php';
            }
        } else {
            require_once '../views/category/create.php';
        }
    }

    public function edit($id) {
        $category = $this->model->getCategoryById($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            
            if ($this->model->updateCategory($id, $name, $description)) {
                header('Location: /categories');
                exit;
            } else {
                $error = "Failed to update category";
                require_once '../views/category/edit.php';
            }
        } else {
            require_once '../views/category/edit.php';
        }
    }

    public function delete($id) {
        if ($this->model->deleteCategory($id)) {
            header('Location: /categories');
            exit;
        } else {
            $error = "Failed to delete category";
            require_once '../views/category/index.php';
        }
    }

    public function show($id) {
        $category = $this->model->getCategoryById($id);
        require_once '../views/category/show.php';
    }
}
?>