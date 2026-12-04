# P12 - Pemrosesan Formulir, MySQLi Prepared Statement, dan PRG

**Nama:** Muhammad Ramadhani  
**NIM:** 2622500046  
**Program Studi:** Sistem Informasi  
**Mata Kuliah:** Pemrograman Web Dasar (IS205)  
**Semester:** Gasal 2026/2027

## Deskripsi
P12 merupakan pengembangan dari proyek P11. Folder P11 tidak diubah. Salinan P12 mempertahankan profil mahasiswa dan tampilan utama, lalu menambahkan pemrosesan formulir dengan POST, validasi PHP, normalisasi checkbox, penyimpanan menggunakan MySQLi Prepared Statement, pola Post-Redirect-Get (PRG), flash message, old input value, pengamanan keluaran HTML, dan penampilan data melalui SELECT.

## Struktur direktori
```text
pertemuan-12/
├── index.php
├── fungsi.php
├── koneksi.php
├── script.js
├── style.css
├── README.md
├── db_pwd_2622500046.sql
└── img/
    └── foto-profil.jpeg
```

## Konfigurasi database
- Host: `localhost`
- Username: `root`
- Password: kosong (sesuaikan dengan konfigurasi MySQL lokal)
- Database: `db_pwd_2622500046`
- Tabel: `tbl_kontak_2622500046`

Nama tabel menggunakan NIM, sesuai pola proyek P11. Struktur kolom P12 menggunakan `semester` (bukan salah ketik `smester` yang terdapat pada dump P11).

## Persiapan dan menjalankan aplikasi
1. Jalankan Laragon/XAMPP, lalu aktifkan Apache dan MySQL.
2. Salin folder `pertemuan-12` ke direktori web server, misalnya `C:\\laragon\\www\\pwd\\`.
3. Buka phpMyAdmin, pilih menu **Import**, lalu impor `db_pwd_2622500046.sql`.
4. Pastikan database dan tabel `tbl_kontak_2622500046` telah terbentuk.
5. Sesuaikan host, username, password, dan database pada `koneksi.php` jika konfigurasi lokal berbeda.
6. Buka `http://localhost/pwd/pertemuan-12/`.

## Penerapan fitur P12
1. **POST dan validasi:** `index.php` memeriksa `$_SERVER["REQUEST_METHOD"]`, mengambil nilai formulir, menormalisasi input teks dengan `trim()`, dan memvalidasi nama, email, semester, tanggal, jenis pesan, minat, program studi, serta pesan.
2. **Checkbox:** hanya nilai `HTML` dan `CSS` yang diterima. Pilihan valid digabungkan menggunakan `implode(", ", $minatValid)` sebelum disimpan.
3. **Prepared Statement:** data disimpan ke `tbl_kontak_2622500046` melalui `mysqli_prepare()`, `mysqli_stmt_bind_param()`, dan `mysqli_stmt_execute()`.
4. **PRG:** setelah POST diproses, aplikasi menjalankan `header("Location: index.php#contact")` lalu `exit`, sehingga refresh browser tidak mengirim ulang POST.
5. **Flash message dan old input:** pesan keberhasilan/kesalahan dan nilai formulir disimpan sementara pada `$_SESSION`, ditampilkan setelah redirect, lalu dihapus.
6. **Keamanan output:** nilai yang ditampilkan ke HTML melewati `htmlspecialchars()` melalui fungsi `bersihkan()`.
7. **READ:** data dibaca menggunakan `SELECT` dan `mysqli_fetch_assoc()`, lalu ditampilkan menggunakan `foreach`.

## Pengujian yang harus dilakukan
- [ ] Apache dan MySQL aktif.
- [ ] Database `db_pwd_2622500046` dan tabel `tbl_kontak_2622500046` tersedia.
- [ ] Halaman profil dapat dibuka.
- [ ] Kirim formulir dengan seluruh data valid; pastikan pesan keberhasilan muncul.
- [ ] Pastikan data baru tampil pada bagian **Data Kontak dari Basis Data**.
- [ ] Refresh halaman setelah berhasil; data tidak terkirim dua kali (PRG).
- [ ] Kirim formulir dengan data tidak valid; pesan kesalahan muncul dan old input dipulihkan.
- [ ] Coba checkbox HTML dan CSS; pastikan pilihan tersimpan sebagai teks, misalnya `HTML, CSS`.
- [ ] Pastikan keluaran teks tampil aman melalui `htmlspecialchars()`.
- [ ] Setelah pengujian, ekspor database melalui phpMyAdmin agar file SQL memuat struktur tabel dan data hasil praktikum terbaru.

**Catatan:** File SQL yang disertakan membuat database dan tabel kosong. Data nyata hasil pengujian belum dapat dimasukkan ke dump sampai aplikasi dijalankan pada MySQL lokal. Setelah berhasil mengirim data, lakukan Export dari phpMyAdmin dan timpa file `db_pwd_2622500046.sql` di folder P12.

## Git dan GitHub
Jalankan perintah berikut dari direktori induk repositori:
```bash
git add pertemuan-12
git commit -m "Menerapkan PRG flash message dan old input P12"
git push
```
Pastikan commit dan push berhasil, lalu kumpulkan URL repositori GitHub yang berisi folder `pertemuan-12` melalui LMS Atma Luhur.
