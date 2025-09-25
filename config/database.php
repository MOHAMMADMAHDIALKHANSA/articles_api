<?php
class Database {
    private $host = "127.0.0.1";
    private $port = "3307";
    private $db_name = "articles_db";
    private $username = "root";
    private $password = "Mm_30102001$";
    private $charset = "utf8mb4";
    public function getConnection(): PDO {
        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        return new PDO($dsn, $this->username, $this->password, $options);
    }
}
