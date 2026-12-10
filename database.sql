CREATE DATABASE perpustakaan
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE perpustakaan;

CREATE TABLE buku (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun SMALLINT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

INSERT INTO buku (judul, penulis, tahun, stok)
VALUES
('Laskar Pelangi', 'Andrea Hirata', 2005, 5),
('Bumi Manusia', 'Pramoedya A. Toer', 1980, 3),
('Filosofi Teras', 'Henry Manampiring', 2018, 4),
('Laut Bercerita', 'Leila S. Chudori', 2017, 2),
('Clean Code', 'Robert C. Martin', 2008, 1),
('PHP & MySQL', 'Jon Duckett', 2022, 0);`buku`