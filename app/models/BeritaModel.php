<?php
class BeritaModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllBerita() {
        $query = "SELECT * FROM berita ORDER BY tanggal DESC";
        return $this->conn->query($query);
    }

    public function getBeritaById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM berita WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahBerita($judul, $konten, $gambar, $tanggal) {
        $stmt = $this->conn->prepare("INSERT INTO berita (judul, konten, gambar, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $konten, $gambar, $tanggal);
        return $stmt->execute();
    }

    public function hapusBerita($id) {
        $stmt = $this->conn->prepare("DELETE FROM berita WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllGaleri() {
        $query = "SELECT * FROM galeri ORDER BY id DESC";
        return $this->conn->query($query);
    }

    public function tambahGaleri($judul, $gambar) {
        $stmt = $this->conn->prepare("INSERT INTO galeri (judul, gambar) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $gambar);
        return $stmt->execute();
    }

    public function hapusGaleri($id) {
        $stmt = $this->conn->prepare("DELETE FROM galeri WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function updateBerita($id, $judul, $konten, $gambar) {
        $stmt = $this->conn->prepare("UPDATE berita SET judul=?, konten=?, gambar=? WHERE id=?");
        $stmt->bind_param("sssi", $judul, $konten, $gambar, $id);
        return $stmt->execute();
    }

    public function updateBeritaTanpaGambar($id, $judul, $konten) {
        $stmt = $this->conn->prepare("UPDATE berita SET judul=?, konten=? WHERE id=?");
        $stmt->bind_param("ssi", $judul, $konten, $id);
        return $stmt->execute();
    }

    public function getGaleriById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM galeri WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateGaleri($id, $judul, $gambar) {
        $stmt = $this->conn->prepare("UPDATE galeri SET judul=?, gambar=? WHERE id=?");
        $stmt->bind_param("ssi", $judul, $gambar, $id);
        return $stmt->execute();
    }

    public function updateGaleriTanpaGambar($id, $judul) {
        $stmt = $this->conn->prepare("UPDATE galeri SET judul=? WHERE id=?");
        $stmt->bind_param("si", $judul, $id);
        return $stmt->execute();
    }

}
?>