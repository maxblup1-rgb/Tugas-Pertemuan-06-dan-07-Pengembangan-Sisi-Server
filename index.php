<?php
require_once 'classes/user.php';

$user = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($user->create($nama, $email, $password)) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location.href='index.php';</script>";
    } else {
        $error = "Gagal menambahkan user.";
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $user->delete($id);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manajemen User</h1>
            <p>Kelola data pengguna sistem</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="card">
            <h3>Tambah User Baru</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="tambah">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit">Simpan User</button>
            </form>
        </div>

        <h3>Daftar User</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = $user->readAll();
                    if ($data->num_rows > 0) {
                        while ($row = $data->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['email']}</td>
                                    <td class='action-links'>
                                        <a href='?hapus={$row['id']}' class='delete' onclick='return confirm(\"Yakin hapus user ini?\")'>Hapus</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='empty-state'>Belum ada data user</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="nav-links">
            <a href="mahasiswa.php">Kelola Data Mahasiswa</a>
        </div>
    </div>
</body>
</html>