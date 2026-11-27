# Tugas-Pertemuan-18---Pemograman-Web-II

# APLIKASI PERSEDIAAN BARANG - MVC NON-FRAMEWORK

Identitas Mahasiswa

Nama   : Riki Ramadhan
NIM    : 231011400777

---
Dosen Pengampu	: Sri Mulyati S.Kom., M.Kom.
Mata Kuliah	: Pemograman Web II
Tugas Pertemuan 18
---

## Struktur Folder Project

```

PersediaanBarang_MVC/
│
├── config/
│   └── koneksi.php
│
├── controller/
│   ├── proses_save.php
│   └── proses_tampil.php
│
├── model/
│   └── save1.php
│
├── view/
│   ├── input2.php
│   └── tampil.php
│
├── database.sql
├── index.php
└── README.txt


Struktur:
- config/koneksi.php       : konfigurasi dan koneksi database
- model/save1.php          : fungsi SQL simpan, tampil, ambil berdasarkan ID, dan hapus
- controller/proses_save.php : memproses input, update, dan hapus
- controller/proses_tampil.php : mengatur proses pengambilan data untuk ditampilkan
- view/input2.php          : form input, pencarian, dan tabel data
- view/tampil.php          : halaman tampil semua data
- index.php                : file utama yang memanggil controller dan view
- database.sql             : database dan tabel

---

### 1. Form Input Data Barang

![Form Input](screenshots/input.png)

### 2. Output Data Persediaan Barang

![Output Data](screenshots/output.png)

### 3. Database

![Database](screenshots/database.png)


## Author

Riki Ramadhan
NIM : 231011400777
