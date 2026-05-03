<?php
require_once __DIR__ . '/../config/database.php';

class Mahasiswa extends Database {

    private $table = "mahasiswa";

    public function create($nim, $nama, $jurusan, $alamat, $email, $no_hp) {
        $query = "INSERT INTO $this->table (nim, nama, jurusan, alamat, email, no_hp) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssss", $nim, $nama, $jurusan, $alamat, $email, $no_hp);
        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM $this->table ORDER BY nim ASC";
        return $this->conn->query($query);
    }

    public function readByNim($nim) {
        $query = "SELECT * FROM $this->table WHERE nim = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $nim);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($nim, $nama, $jurusan, $alamat, $email, $no_hp) {
        $query = "UPDATE $this->table SET nama = ?, jurusan = ?, alamat = ?, email = ?, no_hp = ? WHERE nim = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssss", $nama, $jurusan, $alamat, $email, $no_hp, $nim);
        return $stmt->execute();
    }

    public function delete($nim) {
        $query = "DELETE FROM $this->table WHERE nim = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $nim);
        return $stmt->execute();
    }
}
?>