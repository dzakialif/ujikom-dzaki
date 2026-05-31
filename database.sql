-- Script Pembuatan Database dan Tabel untuk Aplikasi Beasiswa
-- Jalankan script ini di phpMyAdmin atau HeidiSQL (Laragon)

-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS beasiswa_db;
USE beasiswa_db;

-- 2. Buat Tabel Pendaftaran
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    semester INT NOT NULL,
    ipk DECIMAL(3,2) NOT NULL,
    pilihan_beasiswa VARCHAR(50) NOT NULL,
    berkas VARCHAR(255) DEFAULT NULL,
    status_ajuan VARCHAR(50) DEFAULT 'belum di verifikasi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
