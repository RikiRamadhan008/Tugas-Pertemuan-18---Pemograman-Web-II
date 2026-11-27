<?php
// FILE UTAMA: memanggil controller, mengambil data, lalu menampilkan view.
require_once "config/koneksi.php";
require_once "model/save1.php";
require_once "controller/proses_tampil.php";

$nama_mahasiswa = "Riki Ramadhan";
$kataKunci = isset($_GET['cari']) ? trim($_GET['kata_kunci']) : '';
$hasil = prosesTampil($koneksi, $kataKunci);

$editData = null;
if (isset($_GET['edit'])) {
    $editData = ambilDataById($koneksi, $_GET['edit']);
}

$totalPersediaan = 0;
require_once "view/input2.php";
?>
