<?php
require "koneksi.php";

// 1. Ambil filter jenis & kata kunci pencarian dari URL
$jenis = $_GET["jenis"] ?? "";
$cari  = trim($_GET["cari"] ?? "");

// 2. Susun kondisi WHERE secara dinamis
$syarat = [];
$parameter = [];

if ($jenis === "Cerita Biasa" || $jenis === "Dongeng") {
    $syarat[] = "jenis = :jenis";
    $parameter["jenis"] = $jenis;
}

if ($cari !== "") {
    $syarat[] = "(judul LIKE :cari_judul OR penulis LIKE :cari_penulis)";
    $parameter["cari_judul"]   = "%$cari%";
    $parameter["cari_penulis"] = "%$cari%";
}

$where = count($syarat) > 0 ? "WHERE " . implode(" AND ", $syarat) : "";

// 3. Jalankan query
$st = $pdo->prepare("SELECT * FROM buku $where ORDER BY id");
$st->execute($parameter);
$buku = $st->fetchAll();

// 4. Pesan notifikasi
$daftarPesan = [
    "tambah" => "Buku berhasil ditambahkan.",
    "edit"   => "Buku berhasil diubah.",
    "hapus"  => "Buku berhasil dihapus.",
];
$pesan = $daftarPesan[$_GET["pesan"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .menu-tab { display: flex; gap: 8px; margin-bottom: 16px; border-bottom: 2px solid #e5e7eb; padding-bottom: 8px; }
        .menu-tab a { padding: 6px 12px; text-decoration: none; color: #374151; border-radius: 6px; font-weight: 600; }
        .menu-tab a.aktif { background: #111827; color: #ffffff; }
    </style>
</head>
<body>
    <h1>Daftar Buku</h1>

    <?php if ($pesan !== ""): ?>
        <p class="sukses"><?= $pesan ?></p>
    <?php endif; ?>

    <p><a class="tombol" href="tambah.php">+ Tambah Buku</a></p>

    <!-- Menu Pemisah Jenis Buku -->
    <div class="menu-tab">
        <a href="index.php" class="<?= $jenis === '' ? 'aktif' : '' ?>">Semua Buku</a>
        <a href="index.php?jenis=Cerita+Biasa" class="<?= $jenis === 'Cerita Biasa' ? 'aktif' : '' ?>">Buku Cerita Biasa</a>
        <a href="index.php?jenis=Dongeng" class="<?= $jenis === 'Dongeng' ? 'aktif' : '' ?>">Dongeng</a>
    </div>

    <!-- Form Pencarian -->
    <form method="get" class="cari">
        <?php if ($jenis !== ""): ?>
            <input type="hidden" name="jenis" value="<?= e($jenis) ?>">
        <?php endif; ?>
        <input type="text" name="cari" placeholder="Cari judul atau penulis..." value="<?= e($cari) ?>">
        <button type="submit">Cari</button>
        <?php if ($cari !== ""): ?>
            <a class="tombol" href="index.php<?= $jenis !== '' ? '?jenis=' . urlencode($jenis) : '' ?>" style="background: #6b7280;">Reset</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th><th>Judul</th><th>Penulis</th><th>Jenis</th><th>Tahun</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php foreach ($buku as $no => $b): ?>
            <tr>
                <td><?= $no + 1 ?></td>
                <td><?= e($b["judul"]) ?></td>
                <td><?= e($b["penulis"]) ?></td>
                <td><?= e($b["jenis"]) ?></td>
                <td><?= e($b["tahun"]) ?></td>
                <td><?= e($b["stok"]) ?></td>
                <td>
                    <a href="edit.php?id=<?= $b["id"] ?>">Edit</a>
                    <form action="hapus.php" method="post" class="inline"
                          onsubmit="return confirm('Yakin menghapus buku ini?')">
                        <input type="hidden" name="id" value="<?= $b["id"] ?>">
                        <button type="submit" class="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (count($buku) === 0): ?>
            <tr><td colspan="7">Buku tidak ditemukan.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
