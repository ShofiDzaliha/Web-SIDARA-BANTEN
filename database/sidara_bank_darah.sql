-- SIDARA BANTEN - Sistem Informasi Donor dan Bank Darah
-- Database: sidara_bank_darah
-- Jalankan file ini melalui phpMyAdmin pada XAMPP.

CREATE DATABASE IF NOT EXISTS sidara_bank_darah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sidara_bank_darah;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS eligibility_screenings;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS stock_transactions;
DROP TABLE IF EXISTS donation_history;
DROP TABLE IF EXISTS blood_requests;
DROP TABLE IF EXISTS donors;
DROP TABLE IF EXISTS blood_stock;
DROP TABLE IF EXISTS blood_groups;
DROP TABLE IF EXISTS member_users;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(120),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE member_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(120),
    phone VARCHAR(30) NOT NULL,
    city VARCHAR(80) NOT NULL,
    address TEXT,
    password VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE blood_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(5) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE blood_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    region VARCHAR(80) NOT NULL,
    blood_group_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    minimum_stock INT NOT NULL DEFAULT 10,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_region_blood (region, blood_group_id),
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(id)
) ENGINE=InnoDB;

CREATE TABLE donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_code VARCHAR(30) NOT NULL UNIQUE,
    member_user_id INT NULL,
    full_name VARCHAR(150) NOT NULL,
    nik VARCHAR(30),
    gender ENUM('Laki-laki','Perempuan') NOT NULL,
    birth_date DATE,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120),
    address TEXT NOT NULL,
    city VARCHAR(80) NOT NULL,
    blood_group_id INT NOT NULL,
    weight DECIMAL(5,2),
    last_donation_date DATE NULL,
    health_notes TEXT,
    status ENUM('Layak','Perlu Review','Tidak Layak') NOT NULL DEFAULT 'Perlu Review',
    process_status ENUM('Menunggu','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Menunggu',
    officer_note TEXT,
    created_by INT NULL,
    registration_deadline DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (member_user_id) REFERENCES member_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE donation_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    donation_date DATE NOT NULL,
    region VARCHAR(80) NOT NULL,
    blood_group_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    location VARCHAR(150) DEFAULT 'Unit Donor Darah',
    officer_id INT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(id),
    FOREIGN KEY (officer_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_code VARCHAR(30) NOT NULL UNIQUE,
    member_user_id INT NULL,
    requester_name VARCHAR(150) NOT NULL,
    patient_name VARCHAR(150) NOT NULL,
    hospital_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    region VARCHAR(80) NOT NULL,
    blood_group_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    urgency ENUM('Normal','Mendesak','Darurat') NOT NULL DEFAULT 'Normal',
    status ENUM('Menunggu','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Menunggu',
    request_date DATE NOT NULL,
    notes TEXT,
    officer_note TEXT,
    handled_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(id),
    FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (member_user_id) REFERENCES member_users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE stock_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    region VARCHAR(80) NOT NULL,
    blood_group_id INT NOT NULL,
    type ENUM('Masuk','Keluar') NOT NULL,
    quantity INT NOT NULL,
    source VARCHAR(120) NOT NULL,
    reference_code VARCHAR(50),
    notes TEXT,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (blood_group_id) REFERENCES blood_groups(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE eligibility_screenings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NULL,
    full_name VARCHAR(150) NOT NULL,
    age INT NOT NULL,
    weight DECIMAL(5,2) NOT NULL,
    blood_pressure VARCHAR(30),
    hemoglobin DECIMAL(4,1),
    illness_history TEXT,
    last_donation_date DATE NULL,
    result ENUM('Layak','Perlu Review','Tidak Layak') NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    channel ENUM('Email','WhatsApp','Telepon') NOT NULL DEFAULT 'Email',
    scheduled_date DATE NOT NULL,
    sent_status ENUM('Belum Dikirim','Sudah Dikirim') NOT NULL DEFAULT 'Belum Dikirim',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120),
    phone VARCHAR(30),
    message TEXT NOT NULL,
    status ENUM('Baru','Dibaca','Ditindaklanjuti') DEFAULT 'Baru',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (name, username, email, password, role) VALUES
('Administrator SIDARA', 'admin', 'admin@sidarabanten.local', '$2y$12$jOcXGvC5p8AfP29L9cxOLenToNfMiKEi3lVjuilvS11JfdxO8HWmO', 'admin'),
('Petugas Donor', 'petugas', 'petugas@sidarabanten.local', '$2y$12$kR3vqtjwS9wrbij82H/BR.XG8ec/LjjBEFdbhZKiyxNxmpAC4hQ3S', 'petugas');

-- Akun masyarakat umum tidak disediakan sebagai demo.
-- Pengguna masyarakat harus membuat akun sendiri melalui halaman registrasi user.

INSERT INTO blood_groups (group_name) VALUES ('A+'),('A-'),('B+'),('B-'),('O+'),('O-'),('AB+'),('AB-');

INSERT INTO blood_stock (region, blood_group_id, quantity, minimum_stock) VALUES
('Kabupaten Tangerang', 1, 34, 10),
('Kabupaten Tangerang', 2, 8, 10),
('Kabupaten Tangerang', 3, 21, 10),
('Kabupaten Tangerang', 4, 5, 10),
('Kabupaten Tangerang', 5, 42, 15),
('Kabupaten Tangerang', 6, 7, 10),
('Kabupaten Tangerang', 7, 13, 10),
('Kabupaten Tangerang', 8, 4, 10),
('Kabupaten Serang', 1, 20, 10),
('Kabupaten Serang', 2, 6, 10),
('Kabupaten Serang', 3, 18, 10),
('Kabupaten Serang', 4, 4, 10),
('Kabupaten Serang', 5, 25, 15),
('Kabupaten Serang', 6, 5, 10),
('Kabupaten Serang', 7, 10, 10),
('Kabupaten Serang', 8, 3, 10),
('Kabupaten Pandeglang', 1, 14, 10),
('Kabupaten Pandeglang', 2, 3, 10),
('Kabupaten Pandeglang', 3, 11, 10),
('Kabupaten Pandeglang', 4, 2, 10),
('Kabupaten Pandeglang', 5, 18, 15),
('Kabupaten Pandeglang', 6, 4, 10),
('Kabupaten Pandeglang', 7, 7, 10),
('Kabupaten Pandeglang', 8, 1, 10),
('Kabupaten Lebak', 1, 12, 10),
('Kabupaten Lebak', 2, 2, 10),
('Kabupaten Lebak', 3, 9, 10),
('Kabupaten Lebak', 4, 1, 10),
('Kabupaten Lebak', 5, 15, 15),
('Kabupaten Lebak', 6, 3, 10),
('Kabupaten Lebak', 7, 6, 10),
('Kabupaten Lebak', 8, 1, 10),
('Kota Tangerang', 1, 38, 10),
('Kota Tangerang', 2, 9, 10),
('Kota Tangerang', 3, 24, 10),
('Kota Tangerang', 4, 6, 10),
('Kota Tangerang', 5, 45, 15),
('Kota Tangerang', 6, 8, 10),
('Kota Tangerang', 7, 15, 10),
('Kota Tangerang', 8, 5, 10),
('Kota Tangerang Selatan', 1, 30, 10),
('Kota Tangerang Selatan', 2, 7, 10),
('Kota Tangerang Selatan', 3, 19, 10),
('Kota Tangerang Selatan', 4, 5, 10),
('Kota Tangerang Selatan', 5, 35, 15),
('Kota Tangerang Selatan', 6, 6, 10),
('Kota Tangerang Selatan', 7, 12, 10),
('Kota Tangerang Selatan', 8, 4, 10),
('Kota Serang', 1, 22, 10),
('Kota Serang', 2, 5, 10),
('Kota Serang', 3, 15, 10),
('Kota Serang', 4, 3, 10),
('Kota Serang', 5, 27, 15),
('Kota Serang', 6, 5, 10),
('Kota Serang', 7, 11, 10),
('Kota Serang', 8, 3, 10),
('Kota Cilegon', 1, 18, 10),
('Kota Cilegon', 2, 4, 10),
('Kota Cilegon', 3, 12, 10),
('Kota Cilegon', 4, 2, 10),
('Kota Cilegon', 5, 22, 15),
('Kota Cilegon', 6, 4, 10),
('Kota Cilegon', 7, 8, 10),
('Kota Cilegon', 8, 2, 10);

INSERT INTO donors (donor_code, member_user_id, full_name, nik, gender, birth_date, phone, email, address, city, blood_group_id, weight, last_donation_date, health_notes, status, process_status, officer_note, created_by, registration_deadline, created_at) VALUES
('DNR-2026-0001',NULL,'Andi Prasetyo','3671000000000001','Laki-laki','1996-04-12','081234567890','andi@example.com','Jl. Bhayangkara No. 12','Kota Serang',5,68,'2026-01-10','Tidak ada keluhan','Layak','Menunggu','Silakan datang ke UDD wilayah terdekat dengan membawa kartu pendaftaran.',1,DATE_ADD(NOW(), INTERVAL 7 DAY),NOW()),
('DNR-2026-0002',NULL,'Siti Rahmawati','3674000000000002','Perempuan','1998-08-21','082112223333','siti@example.com','Jl. Merdeka No. 8','Kota Tangerang',1,55,'2025-12-18','Riwayat alergi ringan','Perlu Review','Diproses','Data sedang diperiksa oleh petugas.',2,DATE_ADD(NOW(), INTERVAL 7 DAY),NOW()),
('DNR-2026-0003',NULL,'Budi Santoso','3603000000000003','Laki-laki','1992-02-03','085677778888','budi@example.com','Jl. Industri No. 5','Kota Cilegon',3,72,'2026-02-04','Sehat','Layak','Selesai','Donor darah sudah selesai diproses oleh petugas.',2,DATE_ADD(NOW(), INTERVAL 7 DAY),NOW());

INSERT INTO donation_history (donor_id, donation_date, region, blood_group_id, quantity, location, officer_id, notes) VALUES
(1,'2026-01-10','Kota Serang',5,1,'UDD PMI Kota Serang',2,'Donor berjalan lancar'),
(2,'2025-12-18','Kota Tangerang',1,1,'Mobil Donor Kota Tangerang',2,'Perlu review untuk donor berikutnya'),
(3,'2026-02-04','Kota Cilegon',3,1,'UDD PMI Kota Cilegon',2,'Donor reguler');

INSERT INTO blood_requests (request_code, member_user_id, requester_name, patient_name, hospital_name, phone, region, blood_group_id, quantity, urgency, status, request_date, notes, officer_note) VALUES
('REQ-2026-0001',NULL,'Rina','Dewi Kartika','RSUD Banten','081298765432','Kota Serang',5,2,'Mendesak','Menunggu','2026-05-10','Pasien operasi','Permintaan sedang menunggu verifikasi petugas.'),
('REQ-2026-0002',NULL,'Fajar','Hendra','RSUD Kota Tangerang','087700112233','Kota Tangerang',2,1,'Darurat','Diproses','2026-05-11','Butuh segera','Petugas sedang mengecek ketersediaan stok darah wilayah terkait.');

INSERT INTO eligibility_screenings (donor_id, full_name, age, weight, blood_pressure, hemoglobin, illness_history, last_donation_date, result, notes) VALUES
(1,'Andi Prasetyo',30,68,'120/80',14.2,'Tidak ada','2026-01-10','Layak','Memenuhi kriteria dasar'),
(2,'Siti Rahmawati',28,55,'110/70',12.1,'Alergi ringan','2025-12-18','Perlu Review','Perlu konfirmasi petugas');

INSERT INTO notifications (donor_id, title, message, channel, scheduled_date, sent_status) VALUES
(1,'Pengingat Donor Darah','Halo Andi, Anda sudah dapat melakukan donor darah kembali. Terima kasih sudah membantu sesama.','Email','2026-04-10','Belum Dikirim'),
(3,'Pengingat Donor Darah','Halo Budi, jadwal donor berikutnya sudah mendekat. Silakan cek kondisi kesehatan Anda.','WhatsApp','2026-05-04','Belum Dikirim');
