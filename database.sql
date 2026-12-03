-- Database untuk Praktikum 10 (lanjutan CRUD Praktikum 9)
CREATE DATABASE IF NOT EXISTS db_lab10web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_lab10web;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- akun login: admin@mail.com / admin123
INSERT INTO users (nama, email, password, alamat) VALUES
('Administrator', 'admin@mail.com', '$2y$10$9jvuSJvl.gYi1YTHZZbMQ.GvMS/gZt9KW19AT4fYOy4Uvx1fw2U7O', 'Jl. Kampus Pelita Bangsa, Cikarang Pusat, Kabupaten Bekasi'),
('Rina Marlina', 'rina@mail.com', '$2y$10$9jvuSJvl.gYi1YTHZZbMQ.GvMS/gZt9KW19AT4fYOy4Uvx1fw2U7O', 'Perumahan Graha Asri Blok C2 No. 10, Cikarang Utara'),
('Dimas Prasetyo', 'dimas@mail.com', '$2y$10$9jvuSJvl.gYi1YTHZZbMQ.GvMS/gZt9KW19AT4fYOy4Uvx1fw2U7O', 'Jl. Raya Industri No. 5, Tambun Selatan, Bekasi');
