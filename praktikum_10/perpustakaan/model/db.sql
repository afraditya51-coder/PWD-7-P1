CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

DROP TABLE IF EXISTS books;
CREATE TABLE books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    cover VARCHAR(255) NOT NULL DEFAULT ''
);

INSERT INTO books (title, author, genre, description, stock, cover) VALUES
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel Sejarah', 'Kisah Minke pada masa kolonial Hindia Belanda.', 3, 'bumimanusia.jpeg'),
('Laskar Pelangi', 'Andrea Hirata', 'Novel', 'Perjuangan anak-anak Belitung dalam menempuh pendidikan.', 5, 'laskarpelangi.jpeg'),
('Laut Bercerita', 'Leila S. Chudori', 'Fiksi Sejarah', 'Kisah aktivis mahasiswa yang dihilangkan menjelang Reformasi 1998.', 4, 'lautbercerita.jpeg'),
('Negeri 5 Menara', 'A. Fuadi', 'Novel', 'Perjalanan Alif dan sahabatnya di Pondok Madani.', 4, 'negeri5menara.jpeg'),
('Pulang', 'Tere Liye', 'Novel Aksi', 'Perjalanan Bujang dari pedalaman Sumatra hingga menemukan makna pulang.', 6, 'pulang.jpeg');

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
