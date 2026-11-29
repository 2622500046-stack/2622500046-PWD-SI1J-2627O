# P11 - Integrasi PHP dengan MySQL (MySQLi)

**Nama:** Muhammad Ramadhani  
**NIM:** 2622500046  
**Program Studi:** Sistem Informasi  
**Mata Kuliah:** Pemrograman Web Dasar (IS205)  
**Semester:** Gasal 2026/2027

## Deskripsi
Proyek Pertemuan 11 melanjutkan baseline P10. Fokus praktik adalah menghubungkan PHP dengan MySQL menggunakan MySQLi, menjalankan operasi `SELECT`, mengambil hasil menggunakan `mysqli_fetch_assoc()`, menyimpan hasil ke larik PHP, dan menampilkan data menggunakan `foreach`.

## Struktur direktori
```text
pertemuan-11/
├── index.php
├── fungsi.php
├── koneksi.php
├── script.js
├── style.css
├── README.md
├── db_pwd_2622500046.sql
└── img/
```

## Persiapan
1. Jalankan Laragon dan klik **Start All**.
2. Pastikan Apache dan MySQL aktif.
3. Salin folder `pertemuan-11` ke direktori web server, misalnya `C:\laragon\www\pwd\`.
4. Buka `http://localhost/phpmyadmin/`.
5. Pilih **Import**, lalu impor `db_pwd_2622500046.sql`.
6. Jika nama pengguna atau kata sandi MySQL berbeda, sesuaikan variabel pada `koneksi.php`.

## Konfigurasi basis data
- Host: `localhost`
- Username: `root`
- Password: kosong (sesuaikan dengan Laragon masing-masing)
- Database: `db_pwd_2622500046`
- Tabel: `tbl_kontak_2622500046`

Nama database dan tabel menggunakan NIM pemilik proyek. Jika NIM diubah, ubah juga nama database/tabel pada file SQL, `koneksi.php`, dan kueri di `index.php`.

## Menjalankan aplikasi
Akses:
`http://localhost/pwd/pertemuan-11/`

Sesuaikan URL dengan lokasi folder proyek pada komputer masing-masing.

## Alur program P11
1. `index.php` memuat `fungsi.php` dan `koneksi.php` menggunakan `require_once()`.
2. `koneksi.php` mengatur parameter koneksi, menonaktifkan pelaporan otomatis MySQLi, lalu menjalankan `mysqli_connect()`.
3. `index.php` menjalankan `SELECT * FROM tbl_kontak_2622500046` melalui `mysqli_query()`.
4. Hasil diperiksa. Jika kueri gagal, aplikasi menampilkan pesan kegagalan.
5. `mysqli_fetch_assoc()` mengambil setiap baris dan menyimpannya pada `$dataKontak`.
6. `foreach` menampilkan seluruh data. Fungsi `bersihkan()` menggunakan `htmlspecialchars()` untuk mengamankan keluaran HTML.
7. Jika data kosong, halaman menampilkan pesan bahwa belum ada data kontak.

## Pengujian yang harus dilakukan
- [ ] Apache dan MySQL berjalan di Laragon.
- [ ] Database `db_pwd_2622500046` dan tabel `tbl_kontak_2622500046` tersedia.
- [ ] Tabel memiliki sembilan kolom: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`.
- [ ] Halaman utama dapat dibuka tanpa pesan koneksi gagal.
- [ ] Data dari database tampil pada bagian **Data Kontak dari Basis Data**.
- [ ] Uji kondisi data kosong dengan menghapus data contoh di phpMyAdmin; halaman harus menampilkan pesan data kosong.
- [ ] Uji kegagalan koneksi dan kueri secara sementara, lalu kembalikan konfigurasi/nama tabel ke nilai yang benar.
- [ ] Pastikan kode `var_dump()` pengujian tidak aktif pada hasil akhir.

**Catatan batas P11:** Modul ini berfokus pada operasi READ. Form kontak yang tampil pada halaman masih berupa tampilan dan validasi JavaScript; pengiriman formulir belum menyimpan data ke MySQL karena operasi `INSERT` belum termasuk ruang lingkup P11.

## Git dan GitHub
Jalankan dari terminal pada folder proyek:
```bash
git add .
git commit -m "menyelesaikan praktikum P11 integrasi PHP MySQL"
git push
```
Pastikan commit dan push benar-benar berhasil. Kumpulkan URL repositori GitHub yang memuat folder `pertemuan-11` melalui LMS Atma Luhur.

## Berkas gambar profil
Folder `img/` disediakan untuk gambar dari proyek P10. Jika ingin menggunakan foto profil, salin file foto ke folder tersebut dan tambahkan elemen gambar pada bagian profil di `index.php`.
