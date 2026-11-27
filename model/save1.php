<?php
function tampilData($koneksi, $kataKunci = '') {
    if ($kataKunci !== '') {
        $kataKunci = mysqli_real_escape_string($koneksi, $kataKunci);
        $sql = "SELECT * FROM barang
                WHERE nama_barang LIKE '%$kataKunci%'
                OR kode_barang LIKE '%$kataKunci%'
                ORDER BY id DESC";
    } else {
        $sql = "SELECT * FROM barang ORDER BY id DESC";
    }

    return mysqli_query($koneksi, $sql);
}

function ambilDataById($koneksi, $id) {
    $id = (int) $id;
    $hasil = mysqli_query($koneksi, "SELECT * FROM barang WHERE id=$id");
    return mysqli_fetch_assoc($hasil);
}

function simpanData($koneksi, $data) {
    $nama = mysqli_real_escape_string($koneksi, trim($data['nama_barang']));
    $kategori = mysqli_real_escape_string($koneksi, $data['kategori']);
    $lokasi = mysqli_real_escape_string($koneksi, $data['lokasi']);
    $masaPakai = (int) $data['masa_pakai'];
    $jumlahStock = (int) $data['jumlah_stock'];

    $daftarHarga = array(
        "beras" => 15000,
        "gula" => 18000,
        "minyak goreng" => 20000,
        "air mineral" => 5000,
        "teh" => 4000,
        "kopi" => 8000,
        "roti" => 7000,
        "mie instan" => 3500
    );

    $namaKecil = strtolower($nama);
    $hargaSatuan = array_key_exists($namaKecil, $daftarHarga)
        ? $daftarHarga[$namaKecil] : 10000;

    $nilaiPersediaan = $jumlahStock * $hargaSatuan;
    $tanggalExpired = date('Y-m-d', strtotime('+' . $masaPakai . ' days'));

    $hurufAwal = strtoupper(substr($nama, 0, 1));
    $hurufAkhir = strtoupper(substr($nama, -1));
    $kodeKategori = "M";
    if ($kategori == "Minuman") {
        $kodeKategori = "I";
    } elseif ($kategori == "Pangan") {
        $kodeKategori = "P";
    }

    $nomorLokasi = substr($lokasi, -1);
    $digitStock = substr((string) $jumlahStock, -1);
    $kodeBarang = $hurufAwal . $hurufAkhir . "-" . $kodeKategori .
                  $nomorLokasi . "-" . $digitStock;

    $id = isset($data['id']) ? (int) $data['id'] : 0;

    if ($id > 0) {
        $sql = "UPDATE barang SET
                nama_barang='$nama', kategori='$kategori',
                jumlah_stock=$jumlahStock, harga_satuan=$hargaSatuan,
                masa_pakai=$masaPakai, lokasi='$lokasi',
                nilai_persediaan=$nilaiPersediaan,
                kode_barang='$kodeBarang', tanggal_expired='$tanggalExpired'
                WHERE id=$id";
    } else {
        $sql = "INSERT INTO barang
                (nama_barang, kategori, jumlah_stock, harga_satuan, masa_pakai,
                 lokasi, nilai_persediaan, kode_barang, tanggal_expired)
                VALUES ('$nama', '$kategori', $jumlahStock, $hargaSatuan,
                $masaPakai, '$lokasi', $nilaiPersediaan, '$kodeBarang',
                '$tanggalExpired')";
    }

    return mysqli_query($koneksi, $sql);
}

function hapusData($koneksi, $id) {
    $id = (int) $id;
    return mysqli_query($koneksi, "DELETE FROM barang WHERE id=$id");
}
?>
