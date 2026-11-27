<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/save1.php';
$hasil = tampilData($koneksi);
$totalPersediaan = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Persediaan Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 25px; }
        .tombol { display: inline-block; padding: 7px 14px; margin: 2px;
            border: 1px solid #555; border-radius: 4px; background: #eee;
            color: #222; text-decoration: none; font-size: 13px; }
        .form-aksi { display: inline; margin: 0; }
    </style>
</head>
<body>
    <h2>DATA PERSEDIAAN BARANG</h2>
    <p><b>Programmer by Riki Ramadhan</b></p>
    <p><a class="tombol" href="../index.php">KEMBALI KE HALAMAN INPUT</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>NO</th><th>NAMA BARANG</th><th>KATEGORI</th><th>STOCK</th>
            <th>HARGA SATUAN</th><th>MASA PAKAI</th><th>LOKASI SIMPAN</th>
            <th>NILAI PERSEDIAAN</th><th>KODE BARANG</th>
            <th>TANGGAL EXPIRED</th><th>AKSI</th>
        </tr>
        <?php $no = 1; while ($data = mysqli_fetch_assoc($hasil)) {
            $totalPersediaan += $data['nilai_persediaan']; ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama_barang']); ?></td>
            <td><?php echo htmlspecialchars($data['kategori']); ?></td>
            <td><?php echo number_format($data['jumlah_stock'], 0, ',', '.'); ?></td>
            <td>Rp <?php echo number_format($data['harga_satuan'], 0, ',', '.'); ?></td>
            <td><?php echo $data['masa_pakai']; ?> hari</td>
            <td><?php echo htmlspecialchars($data['lokasi']); ?></td>
            <td>Rp <?php echo number_format($data['nilai_persediaan'], 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($data['kode_barang']); ?></td>
            <td><?php echo date('d-m-Y', strtotime($data['tanggal_expired'])); ?></td>
            <td>
                <a class="tombol" href="../index.php?edit=<?php echo $data['id']; ?>">EDIT</a>
                <form class="form-aksi" action="../controller/proses_save.php" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    <button class="tombol" type="submit" name="hapus">HAPUS</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <h3>TOTAL PERSEDIAAN: Rp <?php echo number_format($totalPersediaan, 0, ',', '.'); ?></h3>
</body>
</html>
