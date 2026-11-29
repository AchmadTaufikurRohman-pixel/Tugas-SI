CREATE DATABASE IF NOT EXISTS beasiswa_saw;
USE beasiswa_saw;

CREATE TABLE IF NOT EXISTS calon_beasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nilai_raport DECIMAL(5,2) NOT NULL,
    penghasilan_ortu BIGINT UNSIGNED NOT NULL,
    tanggungan INT UNSIGNED NOT NULL,
    status_rumah VARCHAR(30) NOT NULL,
    daya_listrik VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(5) NOT NULL UNIQUE,
    nama_kriteria VARCHAR(100) NOT NULL,
    bobot DECIMAL(5,2) NOT NULL,
    jenis ENUM('benefit','cost') NOT NULL
);

INSERT IGNORE INTO kriteria (kode, nama_kriteria, bobot, jenis) VALUES
('C1', 'Nilai Raport', 0.20, 'benefit'),
('C2', 'Penghasilan Orang Tua', 0.20, 'cost'),
('C3', 'Jumlah Tanggungan Keluarga', 0.20, 'benefit'),
('C4', 'Status Kepemilikan Rumah', 0.20, 'benefit'),
('C5', 'Daya Listrik', 0.20, 'benefit');
