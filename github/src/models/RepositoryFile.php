<?php

class RepositoryFile {
    private $conn;
    private $table = 'repository_files';

    public $id;
    public $repository_id;
    public $file_path;
    public $file_name;
    public $file_size;
    public $file_type;
    public $content;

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
                  (repository_id, file_path, file_name, file_size, file_type, content) 
                  VALUES (:repository_id, :file_path, :file_name, :file_size, :file_type, :content)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':repository_id', $this->repository_id);
        $stmt->bindParam(':file_path', $this->file_path);
        $stmt->bindParam(':file_name', $this->file_name);
        $stmt->bindParam(':file_size', $this->file_size);
        $stmt->bindParam(':file_type', $this->file_type);
        $stmt->bindParam(':content', $this->content);

        return $stmt->execute();
    }

    public function getByRepository($repository_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE repository_id = :repository_id 
                  ORDER BY file_path ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':repository_id', $repository_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET content = :content, file_size = :file_size 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':content', $this->content);
        $stmt->bindParam(':file_size', $this->file_size);

        return $stmt->execute();
    }

    public static function getFileExtension($filename) {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    public static function getMimeType($extension) {
        $mimes = [
            'php' => 'text/x-php',
            'js' => 'text/javascript',
            'json' => 'application/json',
            'html' => 'text/html',
            'css' => 'text/css',
            'py' => 'text/x-python',
            'java' => 'text/x-java',
            'cpp' => 'text/x-c++src',
            'c' => 'text/x-csrc',
            'sql' => 'text/x-sql',
            'txt' => 'text/plain',
            'md' => 'text/markdown',
            'xml' => 'text/xml',
            'yml' => 'text/yaml',
            'yaml' => 'text/yaml'
        ];

        return $mimes[$extension] ?? 'text/plain';
    }
}
