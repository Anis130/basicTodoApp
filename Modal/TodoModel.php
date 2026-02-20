<?php

require_once 'dbConnect.php';

class TodoModel {
    private $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM todo");
        return $stmt->fetchAll();
    }

    public function add($todoText, $date) {
        $stmt = $this->pdo->prepare("INSERT INTO todo (todo, date, finished) VALUES (?, ?, 0)");
        $stmt->execute([$todoText, $date]);
    }

    public function toggleFinished($id) {
        $stmt = $this->pdo->prepare("UPDATE todo SET finished = NOT finished WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM todo WHERE id = ?");
        $stmt->execute([$id]);
    }
}