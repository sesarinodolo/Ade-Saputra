<?php
require "koneksi.php";

$judul = $penulis = $tahun = $stok = "";
$jenis = "Cerita Biasa";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul   = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $jenis   = $_POST["jenis"] ?? "";
    $tahun   = trim($_POST["tahun"] ?? "");
    $stok    = trim($_POST["stok"] ?? "");

    if ($judul === "" || $penulis === "" || $tahun === "" || $stok === "") {
        $error = "Semua isian wajib diisi.";
    } elseif ($jenis !== "Cerita Biasa" && $jenis !== "Dongeng") {
        $error = "Jenis buku tidak valid.";
    } elseif (!ctype_digit($tahun) || $tahun < 1000 || $tahun > date("Y")) {
        $error = "Tahun tidak valid.";
    } elseif (!ctype_digit($stok) || $stok > 10000) {
        $error = "Stok harus angka 0 sampai 10000.";
    } else {
        $st = $pdo->prepare(
            "INSERT INTO buku (judul, penulis, jenis, tahun, stok)
             VALUES (:judul, :penulis, :jenis, :tahun, :stok)"
        );
        $st->execute([
            "judul"   => $judul,
            "penulis" => $penulis,
            "jenis"   => $jenis,
            "tahun"   => $tahun,
            "stok"    => $stok,
        ]);

        header("Location: index.php?pesan=tambah");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Tambah Buku</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Judul</label>
        <input type="text" name="judul" value="<?= e($judul) ?>">

        <label>Penulis</label>
        <input type="text" name="penulis" value="<?= e($penulis) ?>">

        <label>Jenis Buku</label>
        <select name="jenis">
            <option value="Cerita Biasa" <?= $jenis === "Cerita Biasa" ? "selected" : "" ?>>Cerita Biasa</option>
            <option value="Dongeng" <?= $jenis === "Dongeng" ? "selected" : "" ?>>Dongeng</option>
        </select>

        <label>Tahun</label>
        <input type="number" name="tahun" value="<?= e($tahun) ?>">

        <label>Stok</label>
        <input type="number" name="stok" value="<?= e($stok) ?>">

        <p>
            <button type="submit">Simpan</button>
            <a href="index.php" style="margin-left: 8px;">Batal</a>
        </p>
    </form>
</body>
</html>
