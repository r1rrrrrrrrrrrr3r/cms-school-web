<?php
class SekolahModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getStatistik() {
        $query = "SELECT * FROM statistik LIMIT 1";
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    public function updateStatistik($deskripsi, $visi, $misi, $guru, $siswa) {
        $stmt = $this->conn->prepare("UPDATE statistik SET deskripsi=?, visi=?, misi=?, jumlah_guru=?, jumlah_siswa=? WHERE id=1");
        $stmt->bind_param("sssii", $deskripsi, $visi, $misi, $guru, $siswa);
        return $stmt->execute();
    }

    public function login($username) {
        $stmt = $this->conn->prepare("SELECT * FROM admin WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAllEkskul() {
        $query = "SELECT * FROM ekstrakurikuler ORDER BY id DESC";
        return $this->conn->query($query);
    }

    public function getEkskulById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM ekstrakurikuler WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahEkskul($nama, $deskripsi) {
        $stmt = $this->conn->prepare("INSERT INTO ekstrakurikuler (nama, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        return $stmt->execute();
    }

    public function updateEkskul($id, $nama, $deskripsi) {
        $stmt = $this->conn->prepare("UPDATE ekstrakurikuler SET nama=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("ssi", $nama, $deskripsi, $id);
        return $stmt->execute();
    }

    public function hapusEkskul($id) {
        $stmt = $this->conn->prepare("DELETE FROM ekstrakurikuler WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>