<?php
require_once 'classes/mahasiswa.php';

$mhs = new Mahasiswa();

$nim = $_GET['nim'] ?? '';
$data = $mhs->readByNim($nim);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    if ($mhs->update($nim, $nama, $jurusan, $alamat, $email, $no_hp)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location.href='mahasiswa.php';</script>";
        exit;
    } else {
        $error = "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Mahasiswa</h1>
            <p>Ubah data mahasiswa</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" value="<?= $data['nim'] ?>" disabled>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" cols="30"><?= $data['alamat'] ?></textarea>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $data['email'] ?>">
            </div>
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?= $data['no_hp'] ?>">
            </div>
            <button type="submit">Update</button>
            <a href="mahasiswa.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>