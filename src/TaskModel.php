<?php
// src/TaskModel.php
require_once __DIR__ . '/Database.php';
class TaskModel {
    private $db;
    public function __construct($config) {
        $database = new Database($config);
        $this->db = $database->getConnection();
    }
    public function getAll() {
        $stmt = $this->db->query('SELECT * FROM tasks ORDER BY created_at DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function get($id) {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create($title, $description) {
        $stmt = $this->db->prepare('INSERT INTO tasks (title, description) VALUES (?, ?)');
        $stmt->execute([$title, $description]);
        return $this->get($this->db->lastInsertId());
    }
    public function update($id, $fields) {
        $set = [];
        $params = [];
        foreach ($fields as $key => $value) {
            $set[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        $sql = 'UPDATE tasks SET ' . implode(', ', $set) . ' WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $this->get($id);
    }
    public function toggle($id) {
        $task = $this->get($id);
        if (!$task) return false;
        $newStatus = $task['completed'] ? 0 : 1;
        $stmt = $this->db->prepare('UPDATE tasks SET completed = ? WHERE id = ?');
        $stmt->execute([$newStatus, $id]);
        return $this->get($id);
    }
    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
