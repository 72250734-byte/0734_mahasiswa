<?php
// index.php
require_once "koneksi.php";
require_once "helpers.php";

// Proteksi Halaman: Boleh diakses oleh Admin maupun Mahasiswa
check_role(['admin', 'mahasiswa']);

$sql = "SELECT nim, nama, prodi, hobi, created_at FROM mahasiswa";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa - Portal Kampus</title>
</head>

<body>
    <div>
        <h2>SIUKDW</h2>
        <p>
            Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
            (<em><?= strtoupper($_SESSION['role']) ?></em>)
            | <a href="logout.php">Logout</a>
        </p>
    </div>
    <hr>
    <h3>Daftar Mahasiswa Aktif</h3>

    <!-- HANYA ADMIN YANG DAPAT MELIHAT TOMBOL TAMBAH DATA -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
        <p><a href="daftar.html">+ Tambah Mahasiswa Baru</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Hobi</th>
                <th>Dibuat</th>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["nim"]) ?></td>
                        <td><?= htmlspecialchars($row["nama"]) ?></td>
                        <td><?= htmlspecialchars($row["prodi"]) ?></td>
                        <td><?= htmlspecialchars($row["hobi"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($row["created_at"]) ?></td>
                        <!-- HANYA ADMIN YANG DAPAT MELIHAT TOMBOL EDIT & HAPUS -->
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <td>
                                <a href="edit.php?nim=<?= urlencode($row['nim']) ?>">Edit</a> |
                                <a href="delete.php?nim=<?= urlencode($row['nim']) ?>"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $_SESSION['role'] === 'admin' ? 6 : 5 ?>" style="text-align:center;">Belum ada data
                        mahasiswa.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>