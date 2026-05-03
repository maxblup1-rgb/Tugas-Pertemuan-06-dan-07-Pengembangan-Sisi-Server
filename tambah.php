<?php
require_once 'classes/mahasiswa.php';

$mhs = new Mahasiswa();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if ($mhs->create($nim, $nama, $jurusan, $alamat, $email, $no_hp)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='mahasiswa.php';</script>";
        exit;
    } else {
        $error = "Gagal menambahkan data. Cek NIM atau Email mungkin sudah ada.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Tambah Mahasiswa</h1>
            <p>Isi form berikut untuk menambahkan data mahasiswa</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" cols="30"></textarea>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp">
            </div>
            <button type="submit">Simpan</button>
            <a href="mahasiswa.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>