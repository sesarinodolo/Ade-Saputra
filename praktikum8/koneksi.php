<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=crud_buku;charset=utf8mb4",
    "root",   // username bawaan XAMPP
    "",       // password bawaan XAMPP: kosong
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

// Mengamankan teks sebelum ditampilkan di HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}
