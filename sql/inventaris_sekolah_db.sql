CREATE DATABASE inventaris_sekolah;
USE inventaris_sekolah;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) UNIQUE,
    nama_barang VARCHAR(100),
    merk VARCHAR(100),
    spesifikasi TEXT,
    jumlah INT,
    kondisi ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') DEFAULT 'Baik',
    lokasi VARCHAR(100),
    sumber VARCHAR(100),
    tahun_perolehan YEAR,
    harga DECIMAL(15,2),
    keterangan TEXT
);

INSERT INTO barang (kode_barang, nama_barang, merk, spesifikasi, jumlah, kondisi, lokasi, sumber, tahun_perolehan, harga, keterangan) VALUES
('BRG001', 'Meja Belajar', 'Olympic', 'Kayu Jati', 20, 'Baik', 'Ruang Kelas 1', 'Dana BOS', 2022, 500000.00, 'Baru'),
('BRG002', 'Kursi Siswa', 'IKEA', 'Besi + Kayu', 40, 'Baik', 'Ruang Kelas 1', 'Dana BOS', 2022, 250000.00, 'Baru'),
('BRG003', 'Proyektor', 'Epson', 'HD 1080p', 2, 'Baik', 'Lab Komputer', 'Hibah', 2021, 3500000.00, 'Digunakan untuk presentasi');

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','siswa') NOT NULL,
    nama_lengkap VARCHAR(100)
);

INSERT INTO users (username, password, role, nama_lengkap) VALUES
('admin1', 'admin123', 'admin', 'Administrator Sekolah'),
('siswa1', 'siswa123', 'siswa', 'Budi Santoso');
