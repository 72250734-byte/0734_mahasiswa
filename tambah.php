<?php
require_once "koneksi.php";
require_once "helpers.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'] ?? "";
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $hobi = $_POST['hobi'] ?? null;
    $hobi_str = !empty($hobi) ? implode(',', $hobi) : null;
    $password = MD5($nim);

    $cek_nim = $koneksi->prepare('SELECT nim FROM mahasiswa WHERE nim = ?');
    $cek_nim->bind_param('s', $nim); // 's' = tipe string
    $cek_nim->execute();
    $cek_nim->store_result(); // simpan hasil agar num_rows bisa dipakai


    // CEK NIM 
    if (!validate_nim($nim)) {
        die('ERROR : Nim tidak valid! Harus 8 DIGITTTT');
              
    }

    // SANITASI TEKS
    $nim = sanitize_input($nim);
    $nama = sanitize_input($nama);
    $prodi = sanitize_input($prodi);
    $hobi = sanitize_input($hobi_str);

    

    if ($cek_nim->num_rows() > 0) {
        $pesan = " Data gagal ditambahkan karna. <b>nim</b> sudah terdaftar didatabase";
    } else {
        $cek_nim->close();
        $sql = $koneksi->prepare("INSERT INTO mahasiswa (nim, nama, prodi,hobi, password_hash) VALUES (?, ?, ? , ?, ?)");

        $sql->bind_param('sssss', $nim, $nama, $prodi, $hobi_str, $password);

        if ($sql->execute()) {
            $pesan = "Data sudah berhasil ditambahkan :D";
        } else {
            $pesan = "Data gagal ditambahkan :(" . $sql->error;
        }
        $sql->close();
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.Form Tambah Mahasiswa.</title>
</head>

<body>
    <form action="" method="POST">
        <?php if (isset($pesan)): ?>
            <p><b><?= $pesan; ?></b></p>
        <?php endif; ?>
        <table>
            <tr>
                <td>NIM</td>
                <td><input type="number" name="nim"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Prodi</td>
                <td>
                    <select name="prodi">
                        <option value="0">---Pilih Prodi---</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Informatika">Informatika</option>
                        <option value="Manajemen">Manajemen</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Hobi</td>
                <td>
                    <input type="checkbox" name="hobi[]" value="Koding">Koding
                    <input type="checkbox" name="hobi[]" value="UI/UX">UI/UX
                    <input type="checkbox" name="hobi[]" value="Organisasi">Organisasi
                    <input type="checkbox" name="hobi[]" value="Mancing">Mancing
                    <input type="checkbox" name="hobi[]" value="Nobar">Nobar
                </td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit">submit</button></td>
            </tr>
            <tr>
                <td colspan="2">
                    <p><a href="mahasiswa.php"> Kembali ke daftar mahasiswa </a></p>
                </td>
            </tr>
        </table>
    </form>

</body>


</html>