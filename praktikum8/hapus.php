<?php
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);

    $st = $pdo->prepare("DELETE FROM buku WHERE id = :id");
    $st->execute(["id" => $id]);

    header("Location: index.php?pesan=hapus");
    exit;
}

header("Location: index.php");
exit;
