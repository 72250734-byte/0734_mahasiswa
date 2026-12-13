<?php

require_once "koneksi.php";
require_once "helpers.php";

if (!isset($_POST['submit'])) {
    die('Akses dilarang');
}
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$prodi = $_POST['prodi'];
$hobi_str = implode(", ", $_POST['hobi'] ?? []);
$sql = $koneksi->prepare("UPDATE mahasiswa SET nama = ?, prodi = ?, hobi = ? WHERE nim = ?");
$sql->bind_param("ssss", $nama, $prodi, $hobi_str, $nim);

// CEK NIM 
    if (!validate_nim($nim)) {
        die('ERROR : Nim tidak valid! Harus 8 DIGITTTT');
    }

    // SANITASI TEKS
    $nim = sanitize_input($_POST['nim']);
    $nama = sanitize_input($_POST['nama']);
    $prodi = sanitize_input($_POST['prodi']);
    $hobi_str = process_hobi($_POST['hobi'] ?? []);
    // $hobi = sanitize_input($_POST['hobi_str']);
    
if ($sql->execute()) {
    $pesan_sukses = "Data mahasiswa dengan NIM " . $nim . " berhasil diperbarui";
} else {
    $pesan_error = "Gagal memperbarui data: " . $sql->error;
}
$sql->close();
$koneksi->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Edit Mahasiswa</title>
</head>

<body>
    <?php if (isset($pesan_sukses)): ?>
    <p><b><?= $pesan_sukses ?></b></p>
    <?php elseif (isset($pesan_error)): ?>
    <p><b><?= $pesan_error ?></b></p>
    <?php endif; ?>
    <p>
        <a href="mahasiswa.php">Kembali ke daftar mahasiswa</a>
    </p>
</body>

</html>