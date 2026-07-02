<?php
require_once 'app/models/SekolahModel.php';
require_once 'app/models/BeritaModel.php';

class WebController {
    private $db;
    private $sekolahModel;
    private $beritaModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->sekolahModel = new SekolahModel($this->db);
        $this->beritaModel = new BeritaModel($this->db);
    }

    public function index() {
        $statistik = $this->sekolahModel->getStatistik();
        $berita = $this->beritaModel->getAllBerita();
        $galeri = $this->beritaModel->getAllGaleri(); 
        $ekskul = $this->sekolahModel->getAllEkskul(); 
        require_once 'app/views/public/home.php';
    }

    public function profil() {
        $statistik = $this->sekolahModel->getStatistik();
        require_once 'app/views/public/profil.php';
    }

    public function berita() {
        $berita = $this->beritaModel->getAllBerita();
        require_once 'app/views/public/berita.php';
    }

    public function galeri() {
        $galeri = $this->beritaModel->getAllGaleri();
        require_once 'app/views/public/galeri.php';
    }

    public function ekstrakurikuler() {
        $ekskul = $this->sekolahModel->getAllEkskul(); 
        require_once 'app/views/public/ekstrakurikuler.php';
    }

    public function detail_berita() {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
         
            $detail_berita = $this->beritaModel->getBeritaById($id);
        
            if ($detail_berita) {
                require_once 'app/views/public/detail_berita.php';
            } else {
                header("Location: index.php?page=berita");
                exit;
            }
        } else {
            header("Location: index.php?page=berita");
            exit;
        }
    }
}
?>