# Tugas Pertemuan 18 – Pemrograman Web II

# APLIKASI PERSEDIAAN BARANG – MVC NON-FRAMEWORK

## Identitas Mahasiswa

- **Nama:** Riki Ramadhan
- **NIM:** 231011400777
- **Dosen Pengampu:** Sri Mulyati, S.Kom., M.Kom.
- **Mata Kuliah:** Pemrograman Web II
- **Tugas:** Pertemuan 18

---

## Struktur Folder Project

```text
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
├── screenshots/
│   ├── input.png
│   ├── output.png
│   └── database.png
│
├── database.sql
├── index.php
└── README.txt
```

### Penjelasan Folder

| Folder/File | Fungsi |
|---|---|
| `config/koneksi.php` | Mengatur koneksi database |
| `model/save1.php` | Mengelola perintah SQL dan fungsi database |
| `controller/proses_save.php` | Memproses penyimpanan, edit, dan hapus data |
| `controller/proses_tampil.php` | Mengatur proses pengambilan data |
| `view/input2.php` | Menampilkan form input dan data barang |
| `view/tampil.php` | Menampilkan seluruh data persediaan |
| `index.php` | File utama aplikasi |
| `database.sql` | File database aplikasi |
| `screenshots/` | Menyimpan dokumentasi screenshot aplikasi |

---

## Screenshot

### 1. Form Input Data Barang

![Form Input](screenshots/input.png)

### 2. Output Data Persediaan Barang

![Output Data](screenshots/output.png)

### 3. Database

![Database](screenshots/database.png)

---

## Cara Menjalankan Aplikasi

1. Download atau clone repository.
2. Simpan folder project ke direktori `htdocs` XAMPP.
3. Jalankan Apache dan MySQL.
4. Import file `database.sql` melalui phpMyAdmin.
5. Buka browser.
6. Akses alamat:

```text
http://localhost/PersediaanBarang_MVC/
```

---

## Author

**Riki Ramadhan**  
NIM: 231011400777  
Pemrograman Web II
