<?php

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $username;
    public $email;
    public $password;
    public $avatar_url;
    public $bio;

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
                  (username, email, password, avatar_url) 
                  VALUES (:username, :email, :password, :avatar_url)";

        $stmt = $this->conn->prepare($query);

        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':avatar_url', $this->avatar_url);

        return $stmt->execute();
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByUsername($username) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET bio = :bio, avatar_url = :avatar_url 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':bio', $this->bio);
        $stmt->bindParam(':avatar_url', $this->avatar_url);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }
}
