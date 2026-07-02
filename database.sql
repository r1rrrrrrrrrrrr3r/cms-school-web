CREATE DATABASE IF NOT EXISTS db_lspsekolah;
USE db_lspsekolah;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$Nu35w4pteLfc7BDCIkDPkecjw8wsH8Y2GMfIewUbXLT7zzW6WOxwq');

CREATE TABLE berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    tanggal DATE NOT NULL
);

CREATE TABLE galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    gambar VARCHAR(255) NOT NULL
);

CREATE TABLE statistik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    deskripsi TEXT,
    visi TEXT,
    misi TEXT,
    jumlah_guru INT NOT NULL,
    jumlah_siswa INT NOT NULL
);

CREATE TABLE ekstrakurikuler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL
);

INSERT INTO statistik (id, deskripsi, visi, misi, jumlah_guru, jumlah_siswa) VALUES 
(1, 
 'SMK Strada Jakarta adalah lembaga pendidikan kejuruan yang berdedikasi untuk mencetak tenaga kerja profesional, terampil, dan siap bersaing di dunia industri. Berdiri di bawah naungan Perkumpulan Strada, kami mengedepankan nilai kemanusiaan dan keunggulan kompetensi.', 
 'Menjadi komunitas pendidikan yang unggul, peduli, dan berjiwa melayani dengan mengedepankan nilai-nilai kemanusiaan.', 
 '1. Menyelenggarakan pembelajaran inovatif berbasis teknologi.\n2. Membentuk karakter disiplin dan jujur.\n3. Menjalin kerja sama strategis dengan dunia industri.', 
 52, 
 980);

INSERT INTO berita (judul, konten, gambar, tanggal) VALUES
(
    'Kunjungan Industri Otomotif ke Pabrik Manufaktur Global', 
    'Siswa jurusan Teknik Mesin (TM) SMK Strada Jakarta melaksanakan kunjungan industri ke salah satu pabrik perakitan otomotif terbesar di Bekasi. Kegiatan ini bertujuan untuk memberikan wawasan langsung kepada siswa mengenai standar industri modern dan penggunaan teknologi robotika dalam lini produksi.\n\nSelama kunjungan, para siswa didampingi oleh instruktur pabrik untuk melihat proses dari tahap perakitan rangka hingga pengujian akhir (final inspection). Kepala Program Keahlian menegaskan bahwa kegiatan ini diharapkan dapat memperkecil kesenjangan kompetensi antara dunia pendidikan dan kebutuhan industri saat ini.', 
    'berita1.jpg', 
    '2026-03-10'
),
(
    'Tim TIP SMK Strada Raih Medali Emas Lomba Web Design Nasional', 
    'Prestasi membanggakan kembali diukir oleh siswa jurusan Teknik Informatika dan Pemrograman (TIP) SMK Strada Jakarta. Tim yang beranggotakan tiga siswa berbakat ini berhasil meraih Juara 1 dalam ajang Kompetisi Desain Web Tingkat Nasional yang diselenggarakan di Yogyakarta.\n\nKarya yang mereka buat mengusung tema "Aksesibilitas Pendidikan Digital untuk Daerah Terpencil". Juri memberikan apresiasi tinggi terhadap kebersihan kode dan antarmuka pengguna (UI/UX) yang sangat responsif. Kemenangan ini membuktikan bahwa kualitas kompetensi siswa SMK Strada mampu bersaing di level tertinggi nasional.', 
    'berita2.jpg', 
    '2026-03-15'
),
(
    'Pelaksanaan UKK 2026 Melibatkan Penguji Perusahaan Multinasional', 
    'Pelaksanaan Ujian Kompetensi Keahlian (UKK) tahun 2026 di SMK Strada Jakarta terasa berbeda dari tahun-tahun sebelumnya. Tahun ini, sekolah menggandeng praktisi dan penguji dari berbagai perusahaan multinasional untuk menjamin standar kelulusan siswa sesuai dengan kualifikasi kerja internasional.\n\nSelama ujian berlangsung, siswa diuji secara lisan dan praktik dalam menyelesaikan masalah nyata (case study) yang sering terjadi di dunia kerja. Dengan adanya penguji eksternal ini, sertifikat kompetensi yang didapatkan siswa nantinya akan memiliki bobot yang lebih kuat saat mereka melamar pekerjaan setelah lulus.', 
    'berita3.jpg', 
    '2026-03-20'
),
(
    'Workshop Cyber Security: Membekali Siswa Menghadapi Ancaman Digital', 
    'Dalam upaya meningkatkan literasi digital dan keamanan data, SMK Strada menyelenggarakan Workshop Cyber Security yang diikuti oleh seluruh siswa tingkat akhir. Seminar ini menghadirkan pakar keamanan siber yang membahas metode enkripsi data dan cara mengamankan jaringan dari serangan peretas.\n\nSiswa diajak melakukan simulasi "Defensive Networking" untuk memahami bagaimana celah keamanan pada sebuah server dapat ditutup. Workshop ini menjadi sangat relevan mengingat industri teknologi saat ini sedang sangat membutuhkan tenaga ahli di bidang keamanan informasi yang berintegritas.', 
    'berita4.jpg', 
    '2026-03-25'
),    
(
    'Informasi Penerimaan Siswa Baru Tahun Ajaran 2026/2027', 
    'Penerimaan Peserta Didik Baru (PPDB) SMK Strada Jakarta untuk tahun ajaran 2026/2027 secara resmi telah dibuka. Untuk tahap pertama, sekolah memprioritaskan pendaftaran melalui Jalur Prestasi baik akademik maupun non-akademik dengan kuota terbatas.\n\nBagi calon siswa yang memiliki sertifikat kejuaraan minimal tingkat kota akan mendapatkan beasiswa khusus berupa potongan biaya uang pangkal. Informasi lengkap mengenai prosedur pendaftaran, syarat administrasi, dan jadwal tes seleksi dapat diakses melalui portal resmi sekolah atau datang langsung ke ruang informasi di kampus SMK Strada Jakarta.', 
    'berita5.jpg', 
    '2026-04-01'
);

INSERT INTO galeri (judul, gambar) VALUES
('Aula Utama Sekolah', 'galeri1.jpg'),
('Lab Teknik Informatika Pemrograman', 'galeri2.jpg'),
('Lab Teknik Mekatronika', 'galeri3.jpg'),
('Lab Teknik Sepeda Motor', 'galeri4.jpg'),
('Lab Teknik Permesinan', 'galeri5.jpg'),
('Perpustakaan', 'galeri6.jpg');

INSERT INTO ekstrakurikuler (nama, deskripsi) VALUES
('Pramuka', 'Membentuk karakter mandiri, disiplin, dan jiwa kepemimpinan melalui kegiatan kepanduan yang seru dan menantang.'),
('Futsal', 'Wadah bagi siswa untuk mengasah teknik sepak bola dalam ruangan, kerja sama tim, dan strategi pertandingan.'),
('Basket', 'Mengembangkan kemampuan teknik shooting, dribbling, serta fisik yang kuat untuk meraih prestasi di lapangan basket.'),
('Bulu Tangkis', 'Melatih ketangkasan, kecepatan, dan akurasi pukulan dalam olahraga bulu tangkis baik kategori tunggal maupun ganda.');