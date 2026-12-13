<?php

require_once "koneksi.php";
if (!isset($_GET["nim"]) || empty($_GET["nim"])) {
    die("Error : Parameter NIM tidak ditemukan :(");
}
$nim_targe = $_GET["nim"];



$sql = $koneksi->prepare("DELETE from mahasiswa where nim = ?");
//penjelasan : baris yang digunakan untuk menghapus nim
if ($sql) {
    $sql->bind_param("s", $nim_targe);
    if ($sql->execute()) {
        if ($sql->affected_rows > 0) {
            $pesan_sukses = "Data mahasiswa dengan nim " . $nim_targe . " berhasil dihapus";
        } else {
            $pesan_error = "Gagal menghapus data " . $nim_targe;
        }
    } else {
        $pesan_error = "Gagal menghapus data: " . $sql->error;
    }
    $sql->close();
} else {
    $pesan_error = "Gagal menyiapkan Query SQL " . $koneksi->error;
}
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Status Penghapusan Data</title>
</head>

<body>
    <h2>Status Penghapusan Data (DELETE)</h2>
    <?php if (isset($pesan_sukses)): ?>
    <p style="color: green; font-weight: bold;"><?= $pesan_sukses; ?></p>
    <?php elseif (isset($pesan_error)): ?>
    <p style="color: red; font-weight: bold;"><?= $pesan_error; ?></p>
    <?php endif; ?>
    <p>
        <a href="mahasiswa.php">Kembali ke Daftar Mahasiswa</a>
    </p>
</body>

</html>