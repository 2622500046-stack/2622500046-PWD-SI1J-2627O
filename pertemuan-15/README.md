# PWD – Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)
## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 15
- Topik: CRUD – DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan - 15/`
- Baseline: Kode final P14
## Ruang Lingkup P15
Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel
`tbl_kontak_nim` serta mengintegrasikan operasi CRUD.
Ruang lingkup pengembangan meliputi:
1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key* .
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan kondisi WHERE berdasarkan
*primary key* .
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu
tabel tidak termasuk dalam pembahasan P15.
## Catatan Tahapan Pengembangan
### Tahap A – Pendahuluan
- Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan
CRUD.
- Fokus pengembangan: Penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.
## B.1 Pemeriksaan Artefak P14
- Direktori sumber: `pertemuan - 14/`
- Status aplikasi: [Dapat dijalankan/Tidak dapat dijalankan]
- Fitur READ: [Data berhasil ditampilkan/Tidak berhasil ditampilkan]
- Fitur CREATE: [Berhasil/Tidak berhasil]
- Fitur UPDATE: [Berhasil/Tidak berhasil]
- Fitur DELETE: Belum tersedia pada baseline P14.
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual aplikasi P14.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:** [Tuliskan kendala yang ditemukan atau "Tidak ada".]
## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ [direktori - proyek] \ pertemuan - 15 \ `
**Hasil pemeriksaan struktur direktori:**
- `index.php`: [Tersedia/Tidak tersedia]
- `fungsi.php`: [Tersedia/Tidak tersedia]
- `koneksi.php`: [Tersedia/Tidak tersedia]
- `script.js`: [Tersedia/Tidak tersedia]
- `style.css`: [Tersedia/Tidak tersedia]
- `README.md`: [Tersedia/Tidak tersedia]
- `db - p14 - db_pwd_nim.sql`: [Tersedia/Tidak tersedia]
- Direktori `img/` dan berkas `foto - profil.jpg`: [Tersedia/Tidak tersedia]
**Hasil pemeriksaan layanan:**
- Apache: [Berjalan/Tidak berjalan]
- MySQL: [Berjalan/Tidak berjalan]
**Alamat aplikasi P15:**
`http://localhost/pwd/[direktori - proyek]/pertemuan - 15/`
**Hasil pengujian aplikasi:**
- Halaman utama: [Dapat diakses/Tidak dapat diakses]
- Tampilan profil dan navigasi: [Sesuai/Tidak sesuai]
- Penyajian data kontak: [Data berhasil ditampilkan/Data tidak berhasil ditampilkan]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual struktur direktori, layanan, dan akses aplikasi.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:** [Tuliskan kendala yang ditemukan atau "Tidak ada".]
## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_nim`
- Nama tabel: `tbl_kontak_nim`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: [Ya/Tidak]
- Jumlah record saat pemeriksaan: [Isi jumlah aktual]
- Record yang tersedia untuk pengujian: [Isi ID aktual]
**Hasil pemeriksaan:**
- Basis data tersedia: [Ya/Tidak]
- Tabel kontak tersedia: [Ya/Tidak]
- Struktur atribut sesuai: [Ya/Tidak]
- Primary key dan `AUTO_INCREMENT` sesuai: [Ya/Tidak]
- Record kontak tersedia: [Ya/Tidak]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual basis data, struktur tabel, dan record yang tersedia.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:** [Tuliskan kendala yang ditemukan atau "Tidak ada".]
### Tahap C – Memahami Konsep dan Alur Operasi DELETE
- Operasi: DELETE berdasarkan primary key (`id`).
- Metode pengiriman: POST setelah konfirmasi pengguna.
- Pemrosesan: Validasi primary key dan MySQLi Prepared Statement.
- Penanganan hasil: PRG dan flash message berbasis session.
- Tujuan penghapusan: Satu record pada tabel `tbl_kontak_nim`.
- Perubahan kode: Belum dilakukan pada tahap ini.
- Status: Alur operasi DELETE telah dipahami.
### D.1 Menambahkan Aksi DELETE
- Berkas: `index.php`
- Lokasi: Pemeriksaan daftar aksi formulir POST.
- Aksi yang diizinkan: `tambah`, `update`, dan `hapus`.
- Status: Selesai.
### D.2 Validasi Primary Key DELETE
- Berkas: `index.php`
- Variabel: `$idInput` dan `$idHapus`.
- Validasi: `FILTER_VALIDATE_INT` dengan minimum `1`.
- Status: Kode validasi telah ditambahkan.
- Pengujian fungsional: Dilakukan pada tahap G.
### E. Menjalankan Operasi DELETE
- Berkas: `index.php`
- Kueri: `DELETE FROM tbl_kontak_nim WHERE id = ?`.
- Pemrosesan: MySQLi Prepared Statement.
- Parameter: `$idHapus` dengan tipe integer.
- Pemeriksaan hasil: `mysqli_stmt_affected_rows()`.
- Penanganan hasil: Pesan keberhasilan atau kesalahan melalui session.
- Penutupan statement: `mysqli_stmt_close()`.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Kode DELETE telah ditambahkan.
### F. Menerapkan PRG dan Flash Message
- Pengalihan: `index.php#contact` setelah pemrosesan DELETE.
- Pola: Post - Redirect - Get (PRG).
- Pesan: Keberhasilan dan kesalahan melalui session.
- Penampilan pesan: Menggunakan mekanisme flash message P14.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Pemeriksaan kode selesai.
### G. Menambahkan Formulir DELETE
- Berkas: `index.php` dan `style.css`.
- Formulir: POST dengan nilai `aksi` dan `id`.
- Konfirmasi: JavaScript `confirm()`.
- Tampilan: Tombol Edit dan Delete pada setiap record.
- Pengujian pembatalan penghapusan: Berhasil.
- Pengujian penghapusan dan pesan flash: Berhasil.
- Pemeriksaan data setelah halaman dimuat ulang: Berhasil.
- Status: Selesai.
### H. Persiapan UAS
- Ruang lingkup: Pengembangan aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi UAS: 100 menit.
- Lingkungan pengerjaan: Laragon dan localhost.
- Pengumpulan: Repositori GitHub dan LMS.
- Status: Persiapan teknis dan materi telah diperiksa.
