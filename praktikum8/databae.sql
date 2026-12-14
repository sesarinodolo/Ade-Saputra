
DROP DATABASE IF EXISTS crud_buku;

CREATE DATABASE crud_buku;
USE crud_buku;


CREATE TABLE buku (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul   VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun   INT NOT NULL,
    stok    INT NOT NULL,
    PRIMARY KEY (id)
);


INSERT INTO buku (judul, penulis, tahun, stok) VALUES
    ('Laut Bercerita', 'Leila S. Chudori', 2017, 6),
    ('Atomic Habits', 'James Clear', 2018, 8),
    ('Negeri 5 Menara', 'Ahmad Fuadi', 2009, 4),
    ('Cantik Itu Luka', 'Eka Kurniawan', 2002, 5),
    ('Clean Code', 'Robert C. Martin', 2008, 3);

USE crud_buku;

ALTER TABLE buku ADD COLUMN jenis VARCHAR(50) NOT NULL DEFAULT 'Cerita Biasa' AFTER penulis;

UPDATE buku SET jenis = 'Dongeng' WHERE id IN (3, 4);

