<?php
namespace src\model;
require_once __DIR__ . '/../config/Connection.php';

use src\config\Connection;
use PDO;
use PDOException;

class MahasiswaModel{

    private $conn;

    public function __construct()
    {
        $this->conn = Connection::getConnection();         
    }

    public function getAll()
    {
        $query = "SELECT * from mahasiswa";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertData($nim, $nama, $tempat_lahir, $tgl_lahir, $jenis_kelamin, $tlpn, $alamat)
    {
    try {
        $sql = "INSERT INTO mahasiswa (nim, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, telepon, alamat) 
            VALUES (:nim, :nama, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :telepon, :alamat)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nim', $nim);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':tempat_lahir', $tempat_lahir);
        $stmt->bindParam(':tanggal_lahir', $tgl_lahir);
        $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
        $stmt->bindParam(':telepon', $tlpn);
        $stmt->bindParam(':alamat', $alamat);
        return $stmt->execute();
    } catch (PDOException $e) {
        echo "Gagal menyimpan data: " . $e->getMessage();
        return false;
    }
    }

    public function getByNim($nim)
    {
        try {
            $sql = "SELECT * FROM mahasiswa WHERE nim = :nim";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nim', $nim);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Gagal mengambil data: " . $e->getMessage();
            return false;
        }
    }

    public function UpdateData($nim, $nama, $tempat_lahir, $tgl_lahir, $jenis_kelamin, $tlpn, $alamat)
    {
    try {
        $sql = "UPDATE mahasiswa
            SET nama = :nama,
            tempat_lahir = :tempat_lahir,
            tanggal_lahir = :tanggal_lahir,
            jenis_kelamin = :jenis_kelamin,
            telepon = :telepon,
            alamat = :alamat
            WHERE nim = :nim";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nim', $nim);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':tempat_lahir', $tempat_lahir);
        $stmt->bindParam(':tanggal_lahir', $tgl_lahir);
        $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
        $stmt->bindParam(':telepon', $tlpn);
        $stmt->bindParam(':alamat', $alamat);
        return $stmt->execute();
    } catch (PDOException $e) {
        echo "Gagal memperbarui data: " . $e->getMessage();
        return false;
    }
    }

    public function deleteData($nim)
    {
    try {
        $sql = "DELETE FROM mahasiswa WHERE nim = :nim";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nim', $nim);
        return $stmt->execute();
    } catch (PDOException $e) {
        echo "Gagal menghapus data: " . $e->getMessage();
        return false;
    }
    }

}