<?php

class DB {
    private string $host = "localhost";
    private string $db_name = "db_mvp_kandidat";
    private string $username = "root";
    private string $password = "";
    protected ?PDO $conn = null;
    protected ?PDOStatement $stmt = null;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Koneksi Database Gagal: " . $e->getMessage());
        }
    }

    public function executeQuery(string $query, array $params = []): bool {
        $this->stmt = $this->conn->prepare($query);
        return $this->stmt->execute($params);
    }

    public function getAllResult(): array {
        return $this->stmt ? $this->stmt->fetchAll() : [];
    }
}