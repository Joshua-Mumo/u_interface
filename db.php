<?php
class Database {
    private $host = "127.0.0.1"; // better than localhost
    private $db_name = "u_interface";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_PERSISTENT => true // keeps connection alive
                ]
            );

        } catch(PDOException $e) {
            // DO NOT show real error to users
            die("Database connection failed. Please try again later.");
        }

        return $this->conn;
    }
}
?>