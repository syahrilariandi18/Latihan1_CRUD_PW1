<?php
namespace src\model;

require_once __DIR__ . '/../config/Connection.php';
use src\config\Connection;
use PDO;
use PDOException;

class UserModel {
    private $conn;

    public function __construct()
    {
        // Mengambil koneksi database dari class Connection [cite: 385, 409]
        $this->conn = Connection::getConnection();
    }

    /**
     * Mencari user berdasarkan username untuk keperluan login 
     * * @param string $username
     * @return array|false Data user jika ditemukan, atau false jika tidak ada
     */
    public function findByUsername(string $username)
    {
        try {
            // Query untuk mengambil data user berdasarkan username
            $sql = "SELECT * FROM users WHERE username = :username";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            // Mengembalikan hasil sebagai array asosiatif [cite: 428, 429]
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Tangani error database jika diperlukan
            error_log("Gagal mengambil data user: " . $e->getMessage());
            return false;
        }
    }
}