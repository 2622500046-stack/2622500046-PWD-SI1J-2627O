# P13 - CRUD UPDATE I: Pemilihan Data dan Formulir Edit

**Nama:** Muhammad Ramadhani  
**NIM:** 2622500046  
**Mata Kuliah:** Pemrograman Web Dasar  
**Program Studi:** Sistem Informasi  
**Semester:** Gasal 2026/2027

## Deskripsi

P13 merupakan pengembangan dari proyek P12. Fitur yang diterapkan adalah pemilihan satu data kontak berdasarkan primary key, validasi ID melalui parameter GET, pengambilan satu record menggunakan MySQLi Prepared Statement, dan penampilan data lama pada formulir edit (*prefill*).

Proyek ini mempertahankan fitur CREATE dan READ dari P12. Sesuai batas pembahasan P13, formulir edit belum menyimpan perubahan. Operasi UPDATE akan dikerjakan pada P14.

## Struktur Proyek

- `index.php` - halaman profil, formulir tambah/edit, READ, dan proses pemilihan record P13.
- `fungsi.php` - fungsi `bersihkan()` untuk mengamankan keluaran HTML.
- `koneksi.php` - koneksi ke MySQL.
- `style.css` - tampilan halaman dan kartu data.
- `script.js` - validasi sisi klien untuk formulir tambah.
- `db_pwd_2622500046.sql` - struktur basis data dan tabel.
- `img/foto-profil.jpeg` - foto profil.

## Basis Data

- Database: `db_pwd_2622500046`
- Tabel: `tbl_kontak_2622500046`
- Primary key: `id`

## Fitur P13

1. Tautan Edit pada setiap record di daftar data kontak.
2. Pengiriman primary key melalui URL dengan parameter `id` dan fragment `#contact`.
3. Penerimaan ID melalui `$_GET`.
4. Validasi ID menggunakan `FILTER_VALIDATE_INT` dengan `min_range` 1.
5. Pengambilan satu record dengan `SELECT * ... WHERE id = ?` dan MySQLi Prepared Statement.
6. Penanganan ID tidak valid, record tidak ditemukan, serta kegagalan proses SELECT.
7. Prefill input teks, textarea, radio, checkbox, dan select.
8. Pemisahan mode tambah dan edit. Formulir tambah tetap mempertahankan fitur CREATE P12.
9. Formulir edit hanya menampilkan data lama dan mencegah pengiriman formulir pada P13.

## Cara Menjalankan

1. Salin folder `pertemuan-13` ke direktori `C:/laragon/www/pwd/`.
2. Jalankan Apache dan MySQL melalui Laragon.
3. Pastikan database `db_pwd_2622500046` dan tabel `tbl_kontak_2622500046` tersedia. Jika belum ada, impor `db_pwd_2622500046.sql` melalui phpMyAdmin.
4. Buka `http://localhost/pwd/pertemuan-13/`.
5. Tambahkan data melalui formulir tambah jika tabel belum memiliki data.
6. Pilih tautan Edit pada salah satu kartu data kontak.

## Pengujian P13

Lakukan pengujian berikut dan isi hasil aktual setelah dicoba pada komputer:

| Pengujian | Hasil yang diharapkan | Hasil aktual |
|---|---|---|
| Halaman utama | Halaman dapat dibuka | [Isi setelah diuji] |
| READ | Data kontak tampil | [Isi setelah diuji] |
| Tautan Edit | URL memuat `?id=...#contact` | [Isi setelah diuji] |
| ID valid | Record ditemukan jika tersedia | [Isi setelah diuji] |
| ID `abc` | Pesan ID data tidak valid | [Isi setelah diuji] |
| ID `0` | Pesan ID data tidak valid | [Isi setelah diuji] |
| ID positif tanpa record | Pesan data tidak ditemukan | [Isi setelah diuji] |
| Prefill | Nilai formulir sesuai record | [Isi setelah diuji] |
| Mode tambah | Tombol Kirim/Batal dan CREATE tetap berfungsi | [Isi setelah diuji] |
| Mode edit | Tombol Kirim/Batal tidak tampil dan submit dicegah | [Isi setelah diuji] |

**Catatan hasil pengujian:** [Tuliskan hasil pemeriksaan aktual.]  
**Status pengujian:** [Berhasil/Belum berhasil]  
**Catatan kendala:** [Tuliskan kendala atau Tidak ada.]

## Git

Jalankan perintah berikut dari terminal pada folder proyek:

```bash
git add .
git commit -m "mengerjakan P13 pemilihan data dan formulir edit"
git push
```
