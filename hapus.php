<?php
require_once 'classes/mahasiswa.php';

$nim = $_GET['nim'] ?? '';

if ($nim) {
    $mhs = new Mahasiswa();
    if ($mhs->delete($nim)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location.href='mahasiswa.php';</script>";
    }
} else {
    header("Location: mahasiswa.php");
}
?>