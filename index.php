<?php
require_once "koneksi.php";  //untuk menghubung ke database
// 1. Membuat perintah SQL SELECT (Password sengaja tidak diambil demi keamanan)
//$sql = "SELECT nim, nama, prodi, hobi, created_at FROM mahasiswa"; //mengambil data mahasiswaa //mengesekusi query
$sql = "SELECT nim, nama, prodi, hobi, created_at FROM mahasiswa";
// 2. Mengeksekusi query dan menyimpan hasilnya ke variabel $result (ResultSet)
$result = $koneksi->query($sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Data Mahasiswa</h1>
    <table border=" 1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Hobi</th>
                <th>Dibuat</th>
                <th>Aksi</th>

            </tr>
        </thead>
        <tbody>
            <button><a href="tambah.php">Tambah [+]</a></button>
            <?php
            while ($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td>
                    <?= htmlspecialchars($row['nim']) ?>
                </td>
                <td>
                    <?= htmlspecialchars($row['nama']) ?>
                </td>
                <td><?= htmlspecialchars($row['prodi']) ?></td>
                <td><?= htmlspecialchars($row['hobi'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>

                <td>
                    <a href="form_edit.php?nim=<?= urlencode($row['nim']) ?>">Edit</a>
                    |
                    <a href="delete.php?nim=<?= urlencode($row['nim']) ?>"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                </td>

            </tr>
            <?php
            }
            ?>
        </tbody>
</body>

</html>