<?php

require_once 'Modal/TodoModel.php';

class TodoController {
    private $model;

    public function __construct() {
        $this->model = new TodoModel();
    }

    public function listTodos() {
        $todos = $this->model->getAll();
        require 'View/todos/list.php';
    }

    public function addTodo() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $todoText = trim($_POST['todo'] ?? '');
            $date     = $_POST['date'] ?? date('Y-m-d');

            if (!empty($todoText)) {
                $this->model->add($todoText, $date);
            }
        }
        header('Location: index.php?action=todos');
        exit;
    }

    public function toggle($id) {
        if (!empty($id) && is_numeric($id)) {
            $this->model->toggleFinished((int)$id);
        }
        header('Location: index.php?action=todos');
        exit;
    }

    public function delete($id) {
        if (!empty($id) && is_numeric($id)) {
            $this->model->delete((int)$id);
        }
        header('Location: index.php?action=todos');
        exit;
    }
}