<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Persediaan Barang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 25px; }
        .tombol {
            display: inline-block; padding: 7px 14px; margin: 2px;
            border: 1px solid #555; border-radius: 4px;
            background: #eeeeee; color: #222; text-decoration: none;
            font-size: 13px; cursor: pointer;
        }
        .tombol:hover { background: #d8d8d8; }
        .form-aksi { display: inline; margin: 0; }
        table { margin-bottom: 12px; }
        input[type=text], input[type=number], select { padding: 4px; }
    </style>
</head>
<body>
    <h2>APLIKASI PERSEDIAAN BARANG</h2>
    <p><b>Programmer by Riki Ramadhan</b></p>

    <?php if (isset($_GET['status'])) { ?>
        <?php if ($_GET['status'] == 'sukses') { ?>
            <p>Data berhasil disimpan.</p>
        <?php } elseif ($_GET['status'] == 'hapus_sukses') { ?>
            <p>Data berhasil dihapus.</p>
        <?php } else { ?>
            <p>Data gagal diproses.</p>
        <?php } ?>
    <?php } ?>

    <h3><?php echo ($editData) ? "EDIT DATA BARANG" : "INPUT DATA"; ?></h3>
    <form action="controller/proses_save.php" method="POST">
        <input type="hidden" name="id"
               value="<?php echo ($editData) ? $editData['id'] : ''; ?>">
        <table cellpadding="6">
            <tr>
                <td>Nama Barang</td>
                <td><input type="text" name="nama_barang" required
                    value="<?php echo ($editData) ? htmlspecialchars($editData['nama_barang']) : ''; ?>"></td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>
                    <input type="radio" name="kategori" value="Makanan" required
                    <?php if ($editData && $editData['kategori'] == 'Makanan') echo 'checked'; ?>> 1. Makanan
                    <input type="radio" name="kategori" value="Minuman"
                    <?php if ($editData && $editData['kategori'] == 'Minuman') echo 'checked'; ?>> 2. Minuman
                    <input type="radio" name="kategori" value="Pangan"
                    <?php if ($editData && $editData['kategori'] == 'Pangan') echo 'checked'; ?>> 3. Pangan
                </td>
            </tr>
            <tr>
                <td>Lokasi Penyimpanan</td>
                <td>
                    <select name="lokasi" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php foreach (array('Lokasi 1', 'Lokasi 2', 'Lokasi 3') as $lokasiPilihan) { ?>
                            <option value="<?php echo $lokasiPilihan; ?>"
                            <?php if ($editData && $editData['lokasi'] == $lokasiPilihan) echo 'selected'; ?>>
                                <?php echo $lokasiPilihan; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Masa Pakai</td>
                <td><input type="number" name="masa_pakai" min="1" required
                    value="<?php echo ($editData) ? $editData['masa_pakai'] : ''; ?>"> hari</td>
            </tr>
            <tr>
                <td>Jumlah Stock</td>
                <td><input type="number" name="jumlah_stock" min="1" required
                    value="<?php echo ($editData) ? $editData['jumlah_stock'] : ''; ?>"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button class="tombol" type="submit" name="proses">
                        <?php echo ($editData) ? "SIMPAN PERUBAHAN" : "PROSES"; ?>
                    </button>
                    <?php if ($editData) { ?>
                        <a class="tombol" href="index.php">BATAL EDIT</a>
                    <?php } ?>
                </td>
            </tr>
        </table>
    </form>

    <hr>
    <h3>CARI DATA BARANG</h3>
    <form action="index.php" method="GET">
        <input type="text" name="kata_kunci"
               placeholder="Masukkan nama atau kode barang"
               value="<?php echo htmlspecialchars($kataKunci); ?>">
        <button class="tombol" type="submit" name="cari">CARI</button>
        <a class="tombol" href="index.php">TAMPILKAN SEMUA</a>
    </form>

    <h3>OUTPUT DATA PERSEDIAAN</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>NAMA BARANG</th><th>KATEGORI</th><th>STOCK</th>
            <th>HARGA SATUAN</th><th>MASA PAKAI</th><th>LOKASI SIMPAN</th>
            <th>NILAI PERSEDIAAN</th><th>KODE BARANG</th>
            <th>TANGGAL EXPIRED</th><th>AKSI</th>
        </tr>
        <?php
        if ($hasil && mysqli_num_rows($hasil) > 0) {
            while ($data = mysqli_fetch_assoc($hasil)) {
                $totalPersediaan += $data['nilai_persediaan'];
        ?>
        <tr>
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
                <a class="tombol" href="index.php?edit=<?php echo $data['id']; ?>">EDIT</a>
                <form class="form-aksi" action="controller/proses_save.php" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    <button class="tombol" type="submit" name="hapus">HAPUS</button>
                </form>
            </td>
        </tr>
        <?php
            }
        } else {
            echo '<tr><td colspan="10">Data tidak ditemukan.</td></tr>';
        }
        ?>
    </table>

    <h3>TOTAL PERSEDIAAN: Rp <?php echo number_format($totalPersediaan, 0, ',', '.'); ?></h3>
    <p><a class="tombol" href="view/tampil.php">LIHAT SEMUA DATA</a></p>
</body>
</html>
