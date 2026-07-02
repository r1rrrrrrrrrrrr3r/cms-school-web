<?php
require_once 'app/models/SekolahModel.php';
require_once 'app/models/BeritaModel.php';

class AdminController {
    private $db;
    private $sekolahModel;
    private $beritaModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->sekolahModel = new SekolahModel($this->db);
        $this->beritaModel = new BeritaModel($this->db);
    }

    private function checkAuth() {
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?page=admin&action=login");
            exit;
        }
    }

    public function login() {
        if (isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?page=admin&action=index");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $admin = $this->sekolahModel->login($username);
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                header("Location: index.php?page=admin&action=index");
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        }
        require_once 'app/views/admin/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }

    public function index() {
        $this->checkAuth();
        $statistik = $this->sekolahModel->getStatistik();
        require_once 'app/views/admin/index.php';
    }

    public function data() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->sekolahModel->updateStatistik($_POST['deskripsi'], $_POST['visi'], $_POST['misi'], $_POST['jumlah_guru'], $_POST['jumlah_siswa']);
            header("Location: index.php?page=admin&action=data");
            exit;
        }
        $statistik = $this->sekolahModel->getStatistik();
        require_once 'app/views/admin/data.php';
    }

    public function berita() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $judul = $_POST['judul'];
            $konten = $_POST['konten'];
            $tanggal = date('Y-m-d');
            $gambar = $_FILES['gambar']['name'];
            move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/uploads/" . $gambar);
            $this->beritaModel->tambahBerita($judul, $konten, $gambar, $tanggal);
            header("Location: index.php?page=admin&action=berita");
            exit;
        }
        if (isset($_GET['delete'])) {
            $this->beritaModel->hapusBerita($_GET['delete']);
            header("Location: index.php?page=admin&action=berita");
            exit;
        }
        $berita = $this->beritaModel->getAllBerita();
        require_once 'app/views/admin/berita.php';
    }

    public function edit_berita() {
        $this->checkAuth();
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $judul = $_POST['judul'];
            $konten = $_POST['konten'];
            if (!empty($_FILES['gambar']['name'])) {
                $gambar = $_FILES['gambar']['name'];
                move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/uploads/" . $gambar);
                $this->beritaModel->updateBerita($id, $judul, $konten, $gambar);
            } else {
                $this->beritaModel->updateBeritaTanpaGambar($id, $judul, $konten);
            }
            header("Location: index.php?page=admin&action=berita");
            exit;
        }
        $data_berita = $this->beritaModel->getBeritaById($id);
        require_once 'app/views/admin/berita_edit.php';
    }

    public function galeri() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $judul = $_POST['judul'];
            $gambar = $_FILES['gambar']['name'];
            move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/uploads/" . $gambar);
            $this->beritaModel->tambahGaleri($judul, $gambar);
            header("Location: index.php?page=admin&action=galeri");
            exit;
        }
        if (isset($_GET['delete'])) {
            $this->beritaModel->hapusGaleri($_GET['delete']);
            header("Location: index.php?page=admin&action=galeri");
            exit;
        }
        $galeri = $this->beritaModel->getAllGaleri();
        require_once 'app/views/admin/galeri.php';
    }

    public function ekstrakurikuler() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->sekolahModel->tambahEkskul($_POST['nama'], $_POST['deskripsi']);
            header("Location: index.php?page=admin&action=ekstrakurikuler");
            exit;
        }
        if (isset($_GET['delete'])) {
            $this->sekolahModel->hapusEkskul($_GET['delete']);
            header("Location: index.php?page=admin&action=ekstrakurikuler");
            exit;
        }
        $ekskul = $this->sekolahModel->getAllEkskul();
        require_once 'app/views/admin/ekstrakurikuler.php';
    }

    public function edit_ekskul() {
        $this->checkAuth();
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->sekolahModel->updateEkskul($id, $_POST['nama'], $_POST['deskripsi']);
            header("Location: index.php?page=admin&action=ekstrakurikuler");
            exit;
        }
        $data_ekskul = $this->sekolahModel->getEkskulById($id);
        require_once 'app/views/admin/ekskul_edit.php';
    }

    public function edit_galeri() {
        $this->checkAuth();
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $judul = $_POST['judul'];
            if (!empty($_FILES['gambar']['name'])) {
                $gambar = $_FILES['gambar']['name'];
                move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/uploads/" . $gambar);
                $this->beritaModel->updateGaleri($id, $judul, $gambar);
            } else {
                $this->beritaModel->updateGaleriTanpaGambar($id, $judul);
            }
            header("Location: index.php?page=admin&action=galeri");
            exit;
        }
        $data_galeri = $this->beritaModel->getGaleriById($id);
        require_once 'app/views/admin/galeri_edit.php';
    }
}
?>