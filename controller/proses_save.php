<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/save1.php';

// Proses simpan data baru atau perubahan data
if (isset($_POST['proses'])) {
    if (simpanData($koneksi, $_POST)) {
        header("Location: ../index.php?status=sukses");
        exit;
    } else {
        header("Location: ../index.php?status=gagal");
        exit;
    }
}

// Proses hapus data
if (isset($_POST['hapus'])) {
    if (hapusData($koneksi, $_POST['id'])) {
        header("Location: ../index.php?status=hapus_sukses");
        exit;
    } else {
        header("Location: ../index.php?status=gagal");
        exit;
    }
}

header("Location: ../index.php");
exit;
?>
