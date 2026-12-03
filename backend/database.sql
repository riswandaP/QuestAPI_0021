-- Jalankan di phpMyAdmin (tab SQL). Skema disimpulkan dari query pada insertTM.php & bacaTeman.php.
CREATE DATABASE IF NOT EXISTS TIUMY;
USE TIUMY;

CREATE TABLE IF NOT EXISTS teman (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nama   VARCHAR(100) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    telpon VARCHAR(20)  NOT NULL
);
