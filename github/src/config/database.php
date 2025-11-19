<?php

class Database {
    private static $conn = null;
    private $host = 'localhost';
    private $db_name = 'github_clone';
    private $user = 'root';
    private $password = '';

    public function connect() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                    $this->user,
                    $this->password
                );
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                throw new Exception('Database connection failed: ' . $e->getMessage());
            }
        }
        return self::$conn;
    }

    public static function getInstance() {
        if (self::$conn === null) {
            $db = new self();
            $db->connect();
        }
        return self::$conn;
    }
}
