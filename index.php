<?php

require_once 'Modal/dbConnect.php';
require_once 'Modal/TodoModel.php';
require_once 'Controller/TodoController.php';

$action = $_GET['action'] ?? 'todos';

$controller = new TodoController();

switch ($action) {
    case 'todos':
        $controller->listTodos();
        break;

    case 'add-todo':
        $controller->addTodo();
        break;

    case 'toggle':
        $id = $_GET['id'] ?? null;
        $controller->toggle($id);
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        $controller->delete($id);
        break;

    default:
        echo "Unknown action";
}