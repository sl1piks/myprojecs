<?php

class Repository {
    private $conn;
    private $table = 'repositories';

    public $id;
    public $user_id;
    public $name;
    public $description;
    public $is_public;

    public function __construct($db = null) {
        if ($db !== null) {
            $this->conn = $db;
        } else {
            require_once __DIR__ . '/../config/database.php';
            $this->conn = Database::getInstance();
        }
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, name, description, is_public) 
                  VALUES (:user_id, :name, :description, :is_public)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':is_public', $this->is_public);

        if ($stmt->execute()) {
            $repo_dir = __DIR__ . '/../../storage/repositories/' . $this->user_id . '/' . $this->name;
            @mkdir($repo_dir, 0777, true);
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function getByUserAndName($user_id, $name) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id AND name = :name";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $repo = $this->getById($id);
        if ($repo) {
            $repo_dir = __DIR__ . '/../../storage/repositories/' . $repo['user_id'] . '/' . $repo['name'];
            if (is_dir($repo_dir)) {
                $this->deleteDirectory($repo_dir);
            }

            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }

        return false;
    }

    private function deleteDirectory($path) {
        if (is_dir($path)) {
            $files = array_diff(scandir($path), ['.', '..']);
            foreach ($files as $file) {
                $file_path = $path . '/' . $file;
                is_dir($file_path) ? $this->deleteDirectory($file_path) : @unlink($file_path);
            }
            @rmdir($path);
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, description = :description, is_public = :is_public 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':is_public', $this->is_public);

        return $stmt->execute();
    }

    public function getPublicRepositories($limit = 12) {
        $query = "SELECT r.*, u.username 
                  FROM " . $this->table . " r
                  JOIN users u ON r.user_id = u.id
                  WHERE r.is_public = 1
                  ORDER BY r.created_at DESC
                  LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
