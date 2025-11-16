<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'akademik_db';
    private $username = 'root';
    private $password = '';
    private $conn;

    private static $instance = null;

    private function __construct()
    {
        // DSN HARUS seperti ini → TIDAK BOLEH ADA SPASI & HARUS PAKAI {$this->host}
        $dsn = "mysql:host={$this->host};dbname={$this->db_name}";

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
?>
