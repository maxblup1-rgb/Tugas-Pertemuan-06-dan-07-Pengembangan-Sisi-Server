<?php
require_once 'classes/mahasiswa.php';

$mhs = new Mahasiswa();

if (isset($_GET['hapus'])) {
    $nim = $_GET['hapus'];
    $mhs->delete($nim);
    header("Location: mahasiswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manajemen Mahasiswa</h1>
            <p>Kelola data mahasiswa sistem</p>
        </div>

        <a href="tambah.php" class="btn btn-success">Tambah Mahasiswa</a>

        <h3>Daftar Mahasiswa</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = $mhs->readAll();
                    if ($data->num_rows > 0) {
                        while ($row = $data->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['nim']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['jurusan']}</td>
                                    <td>{$row['alamat']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['no_hp']}</td>
                                    <td class='action-links'>
                                        <a href='edit.php?nim={$row['nim']}' class='edit'>Edit</a>
                                        <a href='hapus.php?nim={$row['nim']}' class='delete' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='empty-state'>Belum ada data mahasiswa</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="nav-links">
            <a href="index.php">Kembali ke User</a>
        </div>
    </div>
</body>
</html>